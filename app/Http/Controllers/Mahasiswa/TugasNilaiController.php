<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengumpulanTugas;
use App\Models\PesertaPraktikum;
use App\Models\TugasPraktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasNilaiController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa belum terdaftar.');

        $pesertaAktif = PesertaPraktikum::with('kelasPraktikum.mataKuliah')
            ->where('nim', $mahasiswa->nim)
            ->where('status_keaktifan', 'Aktif')
            ->get();

        $kelasIds = $pesertaAktif->pluck('id_kelas')->toArray();

        $query = TugasPraktikum::with([
            'kelasPraktikum.mataKuliah',
            'pengumpulanTugas' => fn ($q) => $q->whereIn('id_peserta', $pesertaAktif->pluck('id_peserta')),
        ])
            ->whereIn('id_kelas', $kelasIds);

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }

        $tugass = $query->orderBy('tenggat_waktu')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.tugas.index', compact('tugass', 'pesertaAktif'));
    }

    public function show(TugasPraktikum $tugasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa belum terdaftar.');

        $peserta = PesertaPraktikum::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $tugasPraktikum->id_kelas)
            ->where('status_keaktifan', 'Aktif')
            ->firstOrFail();

        $tugasPraktikum->load('kelasPraktikum.mataKuliah');

        $pengumpulan = PengumpulanTugas::where('id_tugas', $tugasPraktikum->id_tugas)
            ->where('id_peserta', $peserta->id_peserta)
            ->first();

        return view('mahasiswa.tugas.show', compact('tugasPraktikum', 'peserta', 'pengumpulan'));
    }

    public function kumpulkan(Request $request, TugasPraktikum $tugasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa belum terdaftar.');

        $peserta = PesertaPraktikum::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $tugasPraktikum->id_kelas)
            ->where('status_keaktifan', 'Aktif')
            ->first();

        if (! $peserta) {
            return back()->withErrors([
                'error' => 'Anda tidak terdaftar sebagai peserta aktif pada kelas tugas ini.',
            ]);
        }

        $existing = PengumpulanTugas::where('id_tugas', $tugasPraktikum->id_tugas)
            ->where('id_peserta', $peserta->id_peserta)
            ->first();

        // Kunci pengumpulan jika sudah dinilai
        if ($existing && ! is_null($existing->nilai_mentah)) {
            return back()->withErrors([
                'error' => 'Jawaban tugas ini sudah dinilai dan tidak dapat diubah lagi.',
            ]);
        }

        // Kunci pengumpulan baru jika melewati tenggat waktu
        if (! $existing && now()->greaterThan($tugasPraktikum->tenggat_waktu)) {
            return back()->withErrors([
                'error' => 'Tenggat waktu pengumpulan tugas sudah berakhir.',
            ]);
        }

        $request->validate([
            'file_jawaban' => ['required', 'file', 'mimes:pdf,doc,docx,zip,rar,py,cpp,c,java,sql,php,js,txt', 'max:15360'],
        ], [
            'file_jawaban.required' => 'Silakan pilih file jawaban terlebih dahulu.',
            'file_jawaban.max'      => 'Ukuran file jawaban maksimal 15 MB.',
        ]);

        if ($existing?->file_jawaban && Storage::disk('public')->exists($existing->file_jawaban)) {
            Storage::disk('public')->delete($existing->file_jawaban);
        }

        $pathJawaban = $request->file('file_jawaban')->store(
            "pengumpulan-tugas/tugas-{$tugasPraktikum->id_tugas}",
            'public'
        );

        PengumpulanTugas::updateOrCreate(
            [
                'id_tugas'   => $tugasPraktikum->id_tugas,
                'id_peserta' => $peserta->id_peserta,
            ],
            [
                'waktu_kumpul' => now(),
                'file_jawaban' => $pathJawaban,
            ]
        );

        return redirect()->route('mahasiswa.tugas.show', $tugasPraktikum)
            ->with('success', $existing
                ? 'File jawaban tugas berhasil diperbarui.'
                : 'Jawaban tugas berhasil dikumpulkan.');
    }

    public function nilai()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa belum terdaftar.');

        $pesertaList = PesertaPraktikum::with([
            'kelasPraktikum.mataKuliah',
            'kelasPraktikum.tahunAkademik',
            'nilaiAkhir',
            'pengumpulanTugas.tugasPraktikum',
        ])
            ->where('nim', $mahasiswa->nim)
            ->orderByDesc('id_peserta')
            ->get();

        return view('mahasiswa.nilai.index', compact('pesertaList'));
    }
}