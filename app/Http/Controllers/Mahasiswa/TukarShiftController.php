<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\PengajuanTukarShift;
use App\Models\PenugasanAsprak;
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
            'pengaju.programStudi',
            'pengganti',
            'kelasAsal.mataKuliah',
            'kelasTujuan.mataKuliah',
        ])->whereHas('kelasAsal', fn ($q) => $q->where('nip', $dosen->nip));

        if ($request->filled('status')) {
            $query->where('status_persetujuan', $request->status);
        }

        $pengajuans = $query->orderByRaw("FIELD(status_persetujuan, 'Menunggu', 'Disetujui', 'Ditolak')")
            ->latest('id_tukar_shift')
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

        if ($pengajuanTukarShift->status_persetujuan !== 'Menunggu') {
            return back()->withErrors(['error' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'status_persetujuan' => ['required', 'in:Disetujui,Ditolak'],
        ]);

        $namaMahasiswa = $pengajuanTukarShift->pengaju?->nama ?? $pengajuanTukarShift->nim_pengaju;

        if ($validated['status_persetujuan'] === 'Disetujui') {
            // Jika tukar shift Asprak (ada nim_pengganti)
            if ($pengajuanTukarShift->nim_pengganti) {
                DB::transaction(function () use ($pengajuanTukarShift) {
                    if ($pengajuanTukarShift->id_kelas_asal !== $pengajuanTukarShift->id_kelas_tujuan) {
                        $tugasPengaju = PenugasanAsprak::where('nim', $pengajuanTukarShift->nim_pengaju)
                            ->where('id_kelas', $pengajuanTukarShift->id_kelas_asal)
                            ->where('status_tugas', 'Aktif')
                            ->first();

                        $tugasPengganti = PenugasanAsprak::where('nim', $pengajuanTukarShift->nim_pengganti)
                            ->where('id_kelas', $pengajuanTukarShift->id_kelas_tujuan)
                            ->where('status_tugas', 'Aktif')
                            ->first();

                        if ($tugasPengaju && $tugasPengganti) {
                            $tugasPengaju->update(['id_kelas' => $pengajuanTukarShift->id_kelas_tujuan]);
                            $tugasPengganti->update(['id_kelas' => $pengajuanTukarShift->id_kelas_asal]);
                        }
                    }

                    $pengajuanTukarShift->update(['status_persetujuan' => 'Disetujui']);
                });

                return back()->with('success', "Pengajuan tukar shift Asprak {$namaMahasiswa} telah disetujui.");
            }

            // Jika tukar shift Praktikan (Mahasiswa)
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
                    ->where('nim', $pengajuanTukarShift->nim_pengaju)
                    ->where('status_keaktifan', 'Aktif'))
                ->first();

            if ($bentrok) {
                return back()->withErrors([
                    'error' => "Gagal menyetujui: jadwal mahasiswa bentrok dengan {$bentrok->kode_mk} ({$bentrok->nama_kelas}).",
                ]);
            }

            DB::transaction(function () use ($pengajuanTukarShift) {
                PesertaPraktikum::where('nim', $pengajuanTukarShift->nim_pengaju)
                    ->where('id_kelas', $pengajuanTukarShift->id_kelas_asal)
                    ->where('status_keaktifan', 'Aktif')
                    ->update(['id_kelas' => $pengajuanTukarShift->id_kelas_tujuan]);

                $pengajuanTukarShift->update([
                    'status_persetujuan' => 'Disetujui',
                ]);
            });

            return back()->with('success', "Pengajuan tukar shift {$namaMahasiswa} disetujui dan kelas telah dipindahkan.");
        }

        $pengajuanTukarShift->update([
            'status_persetujuan' => 'Ditolak',
        ]);

        return back()->with('success', "Pengajuan tukar shift {$namaMahasiswa} ditolak.");
    }
}