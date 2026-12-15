<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\LowonganAsprak;
use App\Models\Mahasiswa;
use App\Models\SeleksiAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaLowonganController extends Controller
{
    private const GRADE_WEIGHT = [
        'A'  => 6,
        'AB' => 5,
        'B'  => 4,
        'BC' => 3,
        'C'  => 2,
        'D'  => 1,
        'E'  => 0,
    ];

    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        $lowongans = LowonganAsprak::with(['mataKuliah.programStudi', 'mataKuliah.prasyarat', 'tahunAkademik'])
            ->withCount([
                'seleksiAsprak as total_pelamar',
                'seleksiAsprak as total_diterima' => fn ($q) => $q->where('status_seleksi', 'Diterima'),
            ])
            ->where('status_lowongan', 'Dibuka')
            ->orderBy('tanggal_tutup')
            ->get();

        // Tandai status kelayakan prasyarat & status sudah melamar pada tiap lowongan
        $lowongans->each(function ($lowongan) use ($mahasiswa) {
            $evaluasi = $this->cekKelayakanPrasyarat($mahasiswa, $lowongan);
            $lowongan->memenuhi_syarat = $evaluasi['memenuhi'];
            $lowongan->lamaran_saya = $mahasiswa->seleksiAsprak()
                ->where('id_lowongan', $lowongan->id_lowongan)
                ->first();
        });

        $riwayatLamaran = SeleksiAsprak::with(['lowonganAsprak.mataKuliah', 'lowonganAsprak.tahunAkademik'])
            ->where('nim', $mahasiswa->nim)
            ->latest('id_seleksi')
            ->get();

        return view('mahasiswa.lowongan.index', compact('mahasiswa', 'lowongans', 'riwayatLamaran'));
    }

    public function show(LowonganAsprak $lowonganAsprak)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        $lowonganAsprak->load(['mataKuliah.programStudi', 'mataKuliah.prasyarat.mataKuliahPrasyarat', 'tahunAkademik']);

        $evaluasi = $this->cekKelayakanPrasyarat($mahasiswa, $lowonganAsprak);
        $lamaranSaya = SeleksiAsprak::where('nim', $mahasiswa->nim)
            ->where('id_lowongan', $lowonganAsprak->id_lowongan)
            ->first();

        $masihBuka = $lowonganAsprak->status_lowongan === 'Dibuka'
            && now()->toDateString() >= $lowonganAsprak->tanggal_buka->toDateString()
            && now()->toDateString() <= $lowonganAsprak->tanggal_tutup->toDateString();

        return view('mahasiswa.lowongan.show', compact(
            'mahasiswa',
            'lowonganAsprak',
            'evaluasi',
            'lamaranSaya',
            'masihBuka'
        ));
    }

    public function store(Request $request, LowonganAsprak $lowonganAsprak)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        // 1. Cek periode pendaftaran aktif
        $hariIni = now()->toDateString();
        if ($lowonganAsprak->status_lowongan !== 'Dibuka'
            || $hariIni < $lowonganAsprak->tanggal_buka->toDateString()
            || $hariIni > $lowonganAsprak->tanggal_tutup->toDateString()
        ) {
            return back()->withErrors(['error' => 'Pendaftaran untuk lowongan ini sudah ditutup atau belum dibuka.']);
        }

        // 2. Cek duplikasi lamaran
        $sudahMelamar = SeleksiAsprak::where('nim', $mahasiswa->nim)
            ->where('id_lowongan', $lowonganAsprak->id_lowongan)
            ->exists();

        if ($sudahMelamar) {
            return back()->withErrors(['error' => 'Anda sudah mengirimkan lamaran untuk lowongan mata kuliah ini.']);
        }

        // 3. Cek kelayakan nilai prasyarat
        $lowonganAsprak->load('mataKuliah.prasyarat');
        $evaluasi = $this->cekKelayakanPrasyarat($mahasiswa, $lowonganAsprak);
        if (! $evaluasi['memenuhi']) {
            return back()->withErrors([
                'error' => 'Anda belum memenuhi nilai minimum mata kuliah prasyarat yang diwajibkan.',
            ]);
        }

        // 4. Validasi berkas PDF
        $validated = $request->validate([
            'file_cv'        => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'file_transkrip' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'file_cv.mimes'        => 'File CV harus berformat PDF.',
            'file_transkrip.mimes' => 'File Transkrip Nilai harus berformat PDF.',
            'file_cv.max'          => 'Ukuran maksimal file CV adalah 2 MB.',
            'file_transkrip.max'   => 'Ukuran maksimal file Transkrip adalah 2 MB.',
        ]);

        $pathCv = $request->file('file_cv')->store('lamaran/cv', 'public');
        $pathTranskrip = $request->file('file_transkrip')->store('lamaran/transkrip', 'public');

        SeleksiAsprak::create([
            'nim'            => $mahasiswa->nim,
            'id_lowongan'    => $lowonganAsprak->id_lowongan,
            'tanggal_lamar'  => now()->toDateString(),
            'file_cv'        => $pathCv,
            'file_transkrip' => $pathTranskrip,
            'status_seleksi' => 'Menunggu',
        ]);

        return redirect()->route('mahasiswa.lowongan.index')
            ->with('success', "Lamaran asisten praktikum untuk {$lowonganAsprak->mataKuliah->nama_mk} berhasil dikirim.");
    }

    private function cekKelayakanPrasyarat(Mahasiswa $mahasiswa, LowonganAsprak $lowongan): array
    {
        $daftarPrasyarat = $lowongan->mataKuliah->prasyarat ?? collect();

        if ($daftarPrasyarat->isEmpty()) {
            return [
                'memenuhi' => true,
                'detail'   => [],
            ];
        }

        $riwayatMahasiswa = $mahasiswa->riwayatNilaiPrasyarat()->get()->groupBy('kode_mk');
        $detail = [];
        $semuaLulus = true;

        foreach ($daftarPrasyarat as $syarat) {
            $nilaiMhsList = $riwayatMahasiswa->get($syarat->kode_mk_prasyarat);

            // Ambil nilai tertinggi jika mahasiswa pernah mengulang MK
            $nilaiTerbaik = null;
            $bobotTerbaik = -1;

            if ($nilaiMhsList) {
                foreach ($nilaiMhsList as $item) {
                    $bobot = self::GRADE_WEIGHT[$item->nilai_huruf] ?? 0;
                    if ($bobot > $bobotTerbaik) {
                        $bobotTerbaik = $bobot;
                        $nilaiTerbaik = $item->nilai_huruf;
                    }
                }
            }

            $bobotMinimum = self::GRADE_WEIGHT[$syarat->nilai_minimum] ?? 0;
            $lulusSyarat = $nilaiTerbaik !== null && $bobotTerbaik >= $bobotMinimum;

            if (! $lulusSyarat) {
                $semuaLulus = false;
            }

            $detail[] = [
                'kode_mk'       => $syarat->kode_mk_prasyarat,
                'nama_mk'       => $syarat->mataKuliahPrasyarat->nama_mk ?? $syarat->kode_mk_prasyarat,
                'nilai_minimum' => $syarat->nilai_minimum,
                'nilai_mhs'     => $nilaiTerbaik,
                'lulus'         => $lulusSyarat,
            ];
        }

        return [
            'memenuhi' => $semuaLulus,
            'detail'   => $detail,
        ];
    }
}