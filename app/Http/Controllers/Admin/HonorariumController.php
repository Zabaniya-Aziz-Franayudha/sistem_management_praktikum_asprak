<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HonorariumAsprak;
use App\Models\Mahasiswa;
use App\Models\PresensiAsprak;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HonorariumController extends Controller
{
    public function index(Request $request)
    {
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')
            ->orderByDesc('id_tahun_akademik')
            ->get();

        $query = HonorariumAsprak::with(['mahasiswa', 'tahunAkademik']);

        if ($request->filled('bulan')) {
            $query->where('bulan', (int) $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', (int) $request->tahun);
        }

        if ($request->filled('status')) {
            $query->where('status_pencairan', $request->status);
        }

        $honorariums = $query->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->orderBy('nim')
            ->paginate(15)
            ->withQueryString();

        return view('admin.honorarium.index', compact('tahunAkademiks', 'honorariums'));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'id_tahun_akademik' => ['required', 'exists:tahun_akademik,id_tahun_akademik'],
            'bulan'             => ['required', 'integer', 'min:1', 'max:12'],
            'tahun'             => ['required', 'integer', 'min:2020', 'max:2100'],
            'tarif_per_sesi'    => ['required', 'numeric', 'min:0'],
        ]);

        // Hitung jumlah sesi mengajar berstatus 'Valid' per NIM pada bulan & tahun terkait
        $rekapSesi = PresensiAsprak::select('nim', DB::raw('COUNT(*) as total_sesi'))
            ->where('status_validasi', 'Valid')
            ->whereHas('pertemuanPraktikum', function ($q) use ($validated) {
                $q->whereMonth('tanggal_pelaksanaan', (int) $validated['bulan'])
                  ->whereYear('tanggal_pelaksanaan', (int) $validated['tahun']);
            })
            ->groupBy('nim')
            ->get();

        if ($rekapSesi->isEmpty()) {
            return back()->withInput()->withErrors([
                'bulan' => 'Tidak ditemukan presensi mengajar Asprak berstatus Valid pada bulan dan tahun tersebut.',
            ]);
        }

        $tarif = (float) $validated['tarif_per_sesi'];
        $jumlahDiproses = 0;

        DB::transaction(function () use ($rekapSesi, $validated, $tarif, &$jumlahDiproses) {
            foreach ($rekapSesi as $row) {
                $existing = HonorariumAsprak::where('nim', $row->nim)
                    ->where('id_tahun_akademik', $validated['id_tahun_akademik'])
                    ->where('bulan', (int) $validated['bulan'])
                    ->where('tahun', (int) $validated['tahun'])
                    ->first();

                // Jangan timpa honorarium yang sudah berstatus 'Sudah Cair'
                if ($existing && $existing->status_pencairan === 'Sudah Cair') {
                    continue;
                }

                $totalPertemuan = (int) $row->total_sesi;
                $totalHonor = $totalPertemuan * $tarif;

                HonorariumAsprak::updateOrCreate(
                    [
                        'nim'               => $row->nim,
                        'id_tahun_akademik' => $validated['id_tahun_akademik'],
                        'bulan'             => (int) $validated['bulan'],
                        'tahun'             => (int) $validated['tahun'],
                    ],
                    [
                        'total_pertemuan'  => $totalPertemuan,
                        'tarif_per_sesi'   => $tarif,
                        'total_honor'      => $totalHonor,
                        'status_pencairan' => 'Belum Cair',
                    ]
                );

                $jumlahDiproses++;
            }
        });

        return back()->with('success', "Kalkulasi honorarium selesai ({$jumlahDiproses} Asprak diperbarui).");
    }

    public function cairkan(HonorariumAsprak $honorariumAsprak)
    {
        $honorariumAsprak->update([
            'status_pencairan' => 'Sudah Cair',
        ]);

        return back()->with('success', "Honorarium Asprak {$honorariumAsprak->nim} ditandai Sudah Cair.");
    }

    public function destroy(HonorariumAsprak $honorariumAsprak)
    {
        if ($honorariumAsprak->status_pencairan === 'Sudah Cair') {
            return back()->withErrors(['error' => 'Data honorarium yang sudah cair tidak dapat dihapus.']);
        }

        $honorariumAsprak->delete();

        return back()->with('success', 'Data honorarium berhasil dihapus.');
    }
}