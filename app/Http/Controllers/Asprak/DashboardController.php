<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\PenugasanAsprak;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa (NIM) untuk akun Asprak ini belum terdaftar.');

        if (! $mahasiswa->is_asprak) {
            $mahasiswa->update(['is_asprak' => true]);
        }

        $tahunAktif = TahunAkademik::where('status_aktif', true)->first();

        $penugasans = PenugasanAsprak::with([
            'kelasPraktikum' => fn ($q) => $q
                ->with(['mataKuliah', 'dosenKoordinator', 'ruangLaboratorium', 'tahunAkademik'])
                ->withCount([
                    'pesertaPraktikum' => fn ($p) => $p->where('status_keaktifan', 'Aktif'),
                    'pertemuanPraktikum',
                ]),
        ])
            ->where('nim', $mahasiswa->nim)
            ->where('status_tugas', 'Aktif')
            ->when($tahunAktif, fn ($q) => $q->whereHas('kelasPraktikum', fn ($k) => $k->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik)))
            ->get();

        $totalKelas = $penugasans->count();
        $totalPraktikan = $penugasans->sum(fn ($p) => $p->kelasPraktikum->peserta_praktikum_count ?? 0);
        $totalPertemuan = $penugasans->sum(fn ($p) => $p->kelasPraktikum->pertemuan_praktikum_count ?? 0);

        $pengumumans = Pengumuman::whereIn('target_peran', ['Semua', 'Asprak'])
            ->orderByDesc('tanggal_posting')
            ->take(5)
            ->get();

        return view('asprak.index', compact(
            'mahasiswa',
            'tahunAktif',
            'penugasans',
            'totalKelas',
            'totalPraktikan',
            'totalPertemuan',
            'pengumumans'
        ));
    }
}