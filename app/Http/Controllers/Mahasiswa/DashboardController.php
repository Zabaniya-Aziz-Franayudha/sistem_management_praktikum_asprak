<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\LowonganAsprak;
use App\Models\PengumpulanTugas;
use App\Models\Pengumuman;
use App\Models\PesertaPraktikum;
use App\Models\PresensiPraktikan;
use App\Models\TahunAkademik;
use App\Models\TugasPraktikum;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil Mahasiswa belum terdaftar.');

        $tahunAktif = TahunAkademik::where('status_aktif', true)->first();

        // Daftar kelas praktikum aktif yang diikuti mahasiswa pada periode aktif
        $kelasSaya = PesertaPraktikum::with([
            'kelasPraktikum.mataKuliah',
            'kelasPraktikum.ruangLaboratorium',
            'kelasPraktikum.dosenKoordinator',
        ])
            ->where('nim', $mahasiswa->nim)
            ->where('status_keaktifan', 'Aktif')
            ->when($tahunAktif, function ($q) use ($tahunAktif) {
                $q->whereHas('kelasPraktikum', fn ($sub) => $sub->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik));
            })
            ->get();

        $totalPraktikum = $kelasSaya->count();
        $pesertaIds = $kelasSaya->pluck('id_peserta')->toArray();
        $kelasIds   = $kelasSaya->pluck('id_kelas')->toArray();

        // Hitung tugas pada kelas yang diikuti yang belum dikumpulkan mahasiswa
        $tugasSudahKumpulIds = PengumpulanTugas::whereIn('id_peserta', $pesertaIds)
            ->pluck('id_tugas')
            ->toArray();

        $tugasPending = TugasPraktikum::whereIn('id_kelas', $kelasIds)
            ->whereNotIn('id_tugas', $tugasSudahKumpulIds)
            ->count();

        // Hitung persentase kehadiran praktikum
        $totalPresensi = PresensiPraktikan::whereIn('id_peserta', $pesertaIds)->count();
        $totalHadir    = PresensiPraktikan::whereIn('id_peserta', $pesertaIds)
            ->where('status_kehadiran', 'Hadir')
            ->count();

        $persenHadir = $totalPresensi > 0
            ? round(($totalHadir / $totalPresensi) * 100) . '%'
            : '0%';

        // Jumlah lowongan Asprak yang sedang dibuka
        $lowonganAktif = LowonganAsprak::where('status_lowongan', 'Dibuka')->count();

        // Pengumuman terbaru untuk Mahasiswa / Semua
        $pengumumans = Pengumuman::whereIn('target_peran', ['Semua', 'Mahasiswa'])
            ->orderByDesc('tanggal_posting')
            ->take(4)
            ->get();

        return view('mahasiswa.index', compact(
            'mahasiswa',
            'tahunAktif',
            'kelasSaya',
            'totalPraktikum',
            'tugasPending',
            'persenHadir',
            'lowonganAktif',
            'pengumumans'
        ));
    }
}