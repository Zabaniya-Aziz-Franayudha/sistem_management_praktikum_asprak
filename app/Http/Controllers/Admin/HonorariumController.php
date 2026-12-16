<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HonorariumAsprak;
use App\Models\PresensiAsprak;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HonorariumController extends Controller
{
    public function index(Request $request)
    {
        $query = HonorariumAsprak::with(['mahasiswa', 'tahunAkademik'])
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->latest('id_honor');

        if ($request->filled('status')) {
            $query->where('status_pencairan', $request->status);
        }

        $honorariums    = $query->paginate(10)->withQueryString();
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')
            ->orderByDesc('id_tahun_akademik')
            ->get();

        return view('admin.honorarium.index', compact('honorariums', 'tahunAkademiks'));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'id_tahun_akademik' => ['required', 'exists:tahun_akademik,id_tahun_akademik'],
            'bulan'             => ['required', 'integer', 'min:1', 'max:12'],
            'tahun'             => ['required', 'integer', 'min:2020', 'max:2100'],
            'tarif_per_sesi'    => ['required', 'numeric', 'min:0'],
        ]);

        // Hitung presensi Asprak yang status_validasi = 'Valid' berdasarkan tanggal_pelaksanaan
        $rekapPresensi = PresensiAsprak::select('nim', DB::raw('COUNT(*) as total_sesi'))
            ->where('status_validasi', 'Valid')
            ->whereHas('pertemuanPraktikum', function ($q) use ($validated) {
                $q->whereMonth('tanggal_pelaksanaan', $validated['bulan'])
                  ->whereYear('tanggal_pelaksanaan', $validated['tahun'])
                  ->whereHas('kelasPraktikum', fn ($k) => $k->where('id_tahun_akademik', $validated['id_tahun_akademik']));
            })
            ->groupBy('nim')
            ->get();

        if ($rekapPresensi->isEmpty()) {
            return back()->withErrors([
                'bulan' => 'Tidak ditemukan presensi Asprak berstatus Valid pada bulan, tahun, dan tahun akademik tersebut.',
            ]);
        }

        $tarif = (float) $validated['tarif_per_sesi'];

        foreach ($rekapPresensi as $row) {
            $totalSesi  = (int) $row->total_sesi;
            $totalHonor = $totalSesi * $tarif;

            $existing = HonorariumAsprak::where([
                'nim'               => $row->nim,
                'id_tahun_akademik' => $validated['id_tahun_akademik'],
                'bulan'             => $validated['bulan'],
                'tahun'             => $validated['tahun'],
            ])->first();

            // Jangan timpa honorarium yang sudah berstatus Dicairkan
            if ($existing && $existing->status_pencairan === 'Dicairkan') {
                continue;
            }

            HonorariumAsprak::updateOrCreate(
                [
                    'nim'               => $row->nim,
                    'id_tahun_akademik' => $validated['id_tahun_akademik'],
                    'bulan'             => $validated['bulan'],
                    'tahun'             => $validated['tahun'],
                ],
                [
                    'total_pertemuan'  => $totalSesi,
                    'tarif_per_sesi'   => $tarif,
                    'total_honor'      => $totalHonor,
                    'status_pencairan' => 'Diajukan',
                ]
            );
        }

        return redirect()->route('admin.honorarium.index')
            ->with('success', "Berhasil menghitung honorarium untuk {$rekapPresensi->count()} Asprak.");
    }

    public function cairkan(HonorariumAsprak $honorariumAsprak)
    {
        $honorariumAsprak->update([
            'status_pencairan' => 'Dicairkan',
        ]);

        return back()->with('success', "Honorarium {$honorariumAsprak->mahasiswa?->nama} ({$honorariumAsprak->nim}) telah ditandai Dicairkan.");
    }

    public function destroy(HonorariumAsprak $honorariumAsprak)
    {
        if ($honorariumAsprak->status_pencairan === 'Dicairkan') {
            return back()->withErrors(['error' => 'Honorarium yang sudah dicairkan tidak dapat dihapus.']);
        }

        $honorariumAsprak->delete();

        return back()->with('success', 'Data tagihan honorarium berhasil dihapus.');
    }
}