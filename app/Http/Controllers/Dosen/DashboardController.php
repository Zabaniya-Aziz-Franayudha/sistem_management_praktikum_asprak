<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\PengajuanTukarShift;
use App\Models\Pengumuman;
use App\Models\PertemuanPraktikum;
use App\Models\PresensiAsprak;
use App\Models\SeleksiAsprak;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403, 'Profil Dosen Koordinator belum terdaftar.');

        $tahunAktif = TahunAkademik::where('status_aktif', true)->first();

        $kelasKoordinator = KelasPraktikum::with(['mataKuliah', 'ruangLaboratorium', 'tahunAkademik'])
            ->withCount([
                'pesertaPraktikum' => fn ($q) => $q->where('status_keaktifan', 'Aktif'),
                'penugasanAsprak'  => fn ($q) => $q->where('status_tugas', 'Aktif'),
                'pertemuanPraktikum',
            ])
            ->where('nip', $dosen->nip)
            ->when($tahunAktif, fn ($q) => $q->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik))
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $kelasIds = $kelasKoordinator->pluck('id_kelas')->toArray();
        $kodeMks = KelasPraktikum::where('nip', $dosen->nip)
            ->pluck('kode_mk')
            ->unique()
            ->toArray();

        $menungguValidasiPertemuan = PertemuanPraktikum::whereIn('id_kelas', $kelasIds)
            ->where('status_validasi', 'Menunggu Validasi')
            ->count();

        $menungguValidasiPresensiAsprak = PresensiAsprak::whereHas('pertemuanPraktikum', fn ($q) => $q->whereIn('id_kelas', $kelasIds))
            ->where('status_validasi', 'Menunggu')
            ->count();

        $menungguSeleksiAsprak = SeleksiAsprak::whereHas('lowonganAsprak', fn ($q) => $q->whereIn('kode_mk', $kodeMks))
            ->whereIn('status_seleksi', ['Menunggu', 'Lulus Administrasi'])
            ->count();

        $menungguTukarShift = PengajuanTukarShift::where('jenis_tukar', 'Praktikan')
            ->whereIn('id_kelas_asal', $kelasIds)
            ->where('status_persetujuan', 'Menunggu')
            ->count();

        $pengumumans = Pengumuman::whereIn('target_peran', ['Semua', 'Dosen'])
            ->orderByDesc('tanggal_posting')
            ->take(5)
            ->get();

        return view('dosen.index', compact(
            'dosen',
            'tahunAktif',
            'kelasKoordinator',
            'menungguValidasiPertemuan',
            'menungguValidasiPresensiAsprak',
            'menungguSeleksiAsprak',
            'menungguTukarShift',
            'pengumumans'
        ));
    }
}