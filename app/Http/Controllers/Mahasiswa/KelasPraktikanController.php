<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\PesertaPraktikum;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelasPraktikanController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil Mahasiswa belum terdaftar.');

        $tahunAktif = TahunAkademik::where('status_aktif', true)->first();

        $kelasSaya = PesertaPraktikum::with([
            'kelasPraktikum.mataKuliah',
            'kelasPraktikum.ruangLaboratorium',
            'kelasPraktikum.dosenKoordinator',
            'kelasPraktikum.penugasanAsprak.mahasiswa',
        ])
            ->where('nim', $mahasiswa->nim)
            ->when($tahunAktif, function ($q) use ($tahunAktif) {
                $q->whereHas('kelasPraktikum', fn ($sub) => $sub->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik));
            })
            ->latest('id_peserta')
            ->get();

        $mkSudahDiambil = $kelasSaya->where('status_keaktifan', 'Aktif')
            ->pluck('kelasPraktikum.kode_mk')
            ->filter()
            ->unique()
            ->toArray();

        $kelasTersedia = KelasPraktikum::with([
            'mataKuliah',
            'ruangLaboratorium',
            'dosenKoordinator',
            'penugasanAsprak.mahasiswa',
        ])
            ->withCount([
                'pesertaPraktikum' => fn ($q) => $q->where('status_keaktifan', 'Aktif'),
            ])
            ->when($tahunAktif, fn ($q) => $q->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode_mk', 'like', "%{$search}%")
                        ->orWhere('nama_kelas', 'like', "%{$search}%")
                        ->orWhereHas('mataKuliah', fn ($mk) => $mk->where('nama_mk', 'like', "%{$search}%"));
                });
            })
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        return view('mahasiswa.kelas-praktikum.index', compact(
            'tahunAktif',
            'kelasSaya',
            'kelasTersedia',
            'mkSudahDiambil'
        ));
    }

    public function store(KelasPraktikum $kelasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        // Cek apakah sudah mengambil mata kuliah yang sama di tahun akademik tersebut
        $sudahAmbilMk = PesertaPraktikum::where('nim', $mahasiswa->nim)
            ->where('status_keaktifan', 'Aktif')
            ->whereHas('kelasPraktikum', function ($q) use ($kelasPraktikum) {
                $q->where('kode_mk', $kelasPraktikum->kode_mk)
                  ->where('id_tahun_akademik', $kelasPraktikum->id_tahun_akademik);
            })
            ->exists();

        if ($sudahAmbilMk) {
            return back()->withErrors([
                'error' => "Anda sudah terdaftar pada salah satu kelas untuk mata kuliah {$kelasPraktikum->kode_mk}.",
            ]);
        }

        // Cek sisa kuota kelas
        $terisi = PesertaPraktikum::where('id_kelas', $kelasPraktikum->id_kelas)
            ->where('status_keaktifan', 'Aktif')
            ->count();

        if ($terisi >= $kelasPraktikum->kuota_kelas) {
            return back()->withErrors([
                'error' => "Kuota kelas {$kelasPraktikum->kode_mk} ({$kelasPraktikum->nama_kelas}) sudah penuh.",
            ]);
        }

        PesertaPraktikum::updateOrCreate(
            [
                'nim'      => $mahasiswa->nim,
                'id_kelas' => $kelasPraktikum->id_kelas,
            ],
            [
                'tanggal_daftar'   => now()->toDateString(),
                'status_keaktifan' => 'Aktif',
            ]
        );

        return back()->with('success', "Berhasil mendaftar ke kelas {$kelasPraktikum->kode_mk} ({$kelasPraktikum->nama_kelas}).");
    }

    public function destroy(PesertaPraktikum $pesertaPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa || $pesertaPraktikum->nim !== $mahasiswa->nim, 403);

        $pesertaPraktikum->delete();

        return back()->with('success', 'Pendaftaran kelas praktikum berhasil dibatalkan.');
    }
}