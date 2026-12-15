<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\PengajuanTukarShift;
use App\Models\PesertaPraktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TukarShiftController extends Controller
{
    public function index(Request $request)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403, 'Profil dosen tidak ditemukan.');

        $query = PengajuanTukarShift::with([
            'mahasiswa.programStudi',
            'kelasAsal.mataKuliah',
            'kelasTujuan.mataKuliah',
        ])->whereHas('kelasAsal', fn ($q) => $q->where('nip', $dosen->nip));

        if ($request->filled('status')) {
            $query->where('status_pengajuan', $request->status);
        }

        $pengajuans = $query->orderByRaw("FIELD(status_pengajuan, 'Menunggu', 'Disetujui', 'Ditolak')")
            ->latest('id_pengajuan')
            ->paginate(10)
            ->withQueryString();

        return view('dosen.tukar-shift.index', compact('pengajuans'));
    }

    public function update(Request $request, PengajuanTukarShift $pengajuanTukarShift)
    {
        $dosen = Auth::user()->dosenKoordinator;
        if (! $dosen || $pengajuanTukarShift->kelasAsal?->nip !== $dosen->nip) {
            abort(403);
        }

        if ($pengajuanTukarShift->status_pengajuan !== 'Menunggu') {
            return back()->withErrors(['error' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'status_pengajuan' => ['required', 'in:Disetujui,Ditolak'],
            'catatan_dosen'    => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['status_pengajuan'] === 'Disetujui') {
            $kelasTujuan = KelasPraktikum::withCount(['pesertaPraktikum' => fn ($q) => $q->where('status_keaktifan', 'Aktif')])
                ->findOrFail($pengajuanTukarShift->id_kelas_tujuan);

            if ($kelasTujuan->peserta_praktikum_count >= $kelasTujuan->kuota_kelas) {
                return back()->withErrors([
                    'error' => "Gagal menyetujui: kuota kelas tujuan ({$kelasTujuan->nama_kelas}) sudah penuh.",
                ]);
            }

            $bentrok = KelasPraktikum::where('id_tahun_akademik', $kelasTujuan->id_tahun_akademik)
                ->where('id_kelas', '!=', $pengajuanTukarShift->id_kelas_asal)
                ->where('hari', $kelasTujuan->hari)
                ->where('jam_mulai', '<', $kelasTujuan->jam_selesai)
                ->where('jam_selesai', '>', $kelasTujuan->jam_mulai)
                ->whereHas('pesertaPraktikum', fn ($q) => $q
                    ->where('nim', $pengajuanTukarShift->nim)
                    ->where('status_keaktifan', 'Aktif'))
                ->first();

            if ($bentrok) {
                return back()->withErrors([
                    'error' => "Gagal menyetujui: jadwal mahasiswa bentrok dengan {$bentrok->kode_mk} ({$bentrok->nama_kelas}).",
                ]);
            }

            DB::transaction(function () use ($pengajuanTukarShift, $validated) {
                PesertaPraktikum::where('nim', $pengajuanTukarShift->nim)
                    ->where('id_kelas', $pengajuanTukarShift->id_kelas_asal)
                    ->where('status_keaktifan', 'Aktif')
                    ->update(['id_kelas' => $pengajuanTukarShift->id_kelas_tujuan]);

                $pengajuanTukarShift->update([
                    'status_pengajuan' => 'Disetujui',
                    'catatan_dosen'    => $validated['catatan_dosen'] ?? null,
                ]);
            });

            return back()->with('success', "Pengajuan tukar shift {$pengajuanTukarShift->mahasiswa->nama} disetujui dan kelas telah dipindahkan.");
        }

        $pengajuanTukarShift->update([
            'status_pengajuan' => 'Ditolak',
            'catatan_dosen'    => $validated['catatan_dosen'] ?? null,
        ]);

        return back()->with('success', "Pengajuan tukar shift {$pengajuanTukarShift->mahasiswa->nama} ditolak.");
    }
}