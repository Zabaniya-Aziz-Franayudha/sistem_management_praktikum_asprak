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
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        $tahunAktif = TahunAkademik::where('status_aktif', true)->first();

        // Kelas yang diikuti mahasiswa pada periode aktif
        $kelasSaya = PesertaPraktikum::with([
            'kelasPraktikum.mataKuliah',
            'kelasPraktikum.dosenKoordinator',
            'kelasPraktikum.ruangLaboratorium',
            'kelasPraktikum.penugasanAsprak' => fn ($q) => $q->where('status_tugas', 'Aktif')->with('mahasiswa'),
        ])
            ->where('nim', $mahasiswa->nim)
            ->when($tahunAktif, fn ($q) => $q->whereHas('kelasPraktikum', fn ($k) => $k->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik)))
            ->get();

        $kodeMkDiambil = $kelasSaya
            ->where('status_keaktifan', 'Aktif')
            ->pluck('kelasPraktikum.kode_mk')
            ->filter()
            ->toArray();

        // Daftar kelas yang tersedia pada tahun akademik aktif (hitung hanya peserta Aktif)
        $query = KelasPraktikum::with([
            'mataKuliah.programStudi',
            'dosenKoordinator',
            'ruangLaboratorium',
            'penugasanAsprak' => fn ($q) => $q->where('status_tugas', 'Aktif')->with('mahasiswa'),
        ])
            ->withCount(['pesertaPraktikum' => fn ($q) => $q->where('status_keaktifan', 'Aktif')])
            ->when($tahunAktif, fn ($q) => $q->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik), fn ($q) => $q->whereRaw('1 = 0'));

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_mk', 'like', "%{$search}%")
                  ->orWhere('nama_kelas', 'like', "%{$search}%")
                  ->orWhereHas('mataKuliah', fn ($mk) => $mk->where('nama_mk', 'like', "%{$search}%"));
            });
        }

        $daftarKelas = $query->orderBy('kode_mk')->orderBy('nama_kelas')->get();

        return view('mahasiswa.kelas-praktikum.index', compact(
            'mahasiswa',
            'tahunAktif',
            'kelasSaya',
            'daftarKelas',
            'kodeMkDiambil'
        ));
    }

    public function store(KelasPraktikum $kelasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        if (! $kelasPraktikum->tahunAkademik?->status_aktif) {
            return back()->withErrors(['error' => 'Pendaftaran hanya dibuka untuk kelas pada Tahun Akademik aktif.']);
        }

        // 1. Cek apakah mahasiswa sudah terdaftar aktif pada mata kuliah yang sama di periode ini
        $sudahAmbilMk = PesertaPraktikum::where('nim', $mahasiswa->nim)
            ->where('status_keaktifan', 'Aktif')
            ->whereHas('kelasPraktikum', fn ($q) => $q
                ->where('kode_mk', $kelasPraktikum->kode_mk)
                ->where('id_tahun_akademik', $kelasPraktikum->id_tahun_akademik))
            ->exists();

        if ($sudahAmbilMk) {
            return back()->withErrors([
                'error' => "Anda sudah terdaftar aktif pada mata kuliah {$kelasPraktikum->kode_mk}. Gunakan menu Tukar Shift jika ingin pindah jadwal.",
            ]);
        }

        // 2. Cek ketersediaan kuota kelas (hanya hitung peserta Aktif)
        $jumlahPesertaAktif = $kelasPraktikum->pesertaPraktikum()
            ->where('status_keaktifan', 'Aktif')
            ->count();

        if ($jumlahPesertaAktif >= $kelasPraktikum->kuota_kelas) {
            return back()->withErrors([
                'error' => "Kuota kelas {$kelasPraktikum->kode_mk} ({$kelasPraktikum->nama_kelas}) sudah penuh.",
            ]);
        }

        // 3. Cek bentrok jadwal dengan kelas praktikum aktif lainnya
        $bentrok = KelasPraktikum::where('id_tahun_akademik', $kelasPraktikum->id_tahun_akademik)
            ->where('hari', $kelasPraktikum->hari)
            ->where('jam_mulai', '<', $kelasPraktikum->jam_selesai)
            ->where('jam_selesai', '>', $kelasPraktikum->jam_mulai)
            ->whereHas('pesertaPraktikum', fn ($q) => $q
                ->where('nim', $mahasiswa->nim)
                ->where('status_keaktifan', 'Aktif'))
            ->first();

        if ($bentrok) {
            return back()->withErrors([
                'error' => "Jadwal bentrok dengan kelas {$bentrok->kode_mk} ({$bentrok->nama_kelas}) pada hari {$bentrok->hari} pukul " . substr($bentrok->jam_mulai, 0, 5) . '–' . substr($bentrok->jam_selesai, 0, 5) . '.',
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

        return redirect()->route('mahasiswa.kelas-praktikum.index')
            ->with('success', "Berhasil mendaftar ke kelas {$kelasPraktikum->kode_mk} ({$kelasPraktikum->nama_kelas}).");
    }

    public function destroy(PesertaPraktikum $pesertaPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        if (! $mahasiswa || $pesertaPraktikum->nim !== $mahasiswa->nim) {
            abort(403);
        }

        if ($pesertaPraktikum->presensiPraktikan()->exists() || $pesertaPraktikum->nilaiPraktikan()->exists()) {
            return back()->withErrors([
                'error' => 'Pendaftaran kelas tidak dapat dibatalkan karena kegiatan praktikum sudah berjalan.',
            ]);
        }

        $pesertaPraktikum->delete();

        return redirect()->route('mahasiswa.kelas-praktikum.index')
            ->with('success', 'Pendaftaran kelas praktikum berhasil dibatalkan.');
    }
}