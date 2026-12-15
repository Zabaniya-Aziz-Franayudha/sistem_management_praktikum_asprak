<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\NilaiAkhir;
use App\Models\PenugasanAsprak;
use App\Models\PengumpulanTugas;
use App\Models\PesertaPraktikum;
use App\Models\PresensiPraktikan;
use App\Models\TugasPraktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TugasNilaiController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $kelasIds = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->pluck('id_kelas')
            ->toArray();

        $query = TugasPraktikum::with('kelasPraktikum.mataKuliah')
            ->withCount([
                'pengumpulanTugas',
                'pengumpulanTugas as terkoreksi_count' => fn ($q) => $q->whereNotNull('nilai_mentah'),
            ])
            ->whereIn('id_kelas', $kelasIds);

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }

        $tugass = $query->latest('tenggat_waktu')
            ->paginate(10)
            ->withQueryString();

        $kelasAmpuan = KelasPraktikum::with('mataKuliah')
            ->withCount(['pesertaPraktikum' => fn ($q) => $q->where('status_keaktifan', 'Aktif')])
            ->whereIn('id_kelas', $kelasIds)
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $selectedKelasId = $request->filled('kelas') ? (int) $request->kelas : ($kelasAmpuan->first()?->id_kelas);

        $rekapNilaiKelas = null;
        if ($selectedKelasId && in_array($selectedKelasId, $kelasIds)) {
            $rekapNilaiKelas = PesertaPraktikum::with(['mahasiswa', 'nilaiAkhir'])
                ->where('id_kelas', $selectedKelasId)
                ->where('status_keaktifan', 'Aktif')
                ->orderBy('nim')
                ->get();
        }

        return view('asprak.tugas.index', compact(
            'tugass',
            'kelasAmpuan',
            'selectedKelasId',
            'rekapNilaiKelas'
        ));
    }

    public function create(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $kelasAktif = KelasPraktikum::with(['mataKuliah', 'tahunAkademik'])
            ->whereHas('penugasanAsprak', fn ($q) => $q
                ->where('nim', $mahasiswa->nim)
                ->where('status_tugas', 'Aktif'))
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $selectedKelasId = $request->query('kelas');

        return view('asprak.tugas.create', compact('kelasAktif', 'selectedKelasId'));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $request->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        if (! $diizinkan) {
            return back()->withInput()->withErrors([
                'id_kelas' => 'Anda tidak terdaftar sebagai Asprak aktif pada kelas yang dipilih.',
            ]);
        }

        $validated = $request->validate([
            'id_kelas'       => ['required', 'exists:kelas_praktikum,id_kelas'],
            'judul_tugas'    => ['required', 'string', 'max:150'],
            'deskripsi'      => ['nullable', 'string'],
            'tenggat_waktu'  => ['required', 'date'],
            'nilai_maksimal' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $tugas = TugasPraktikum::create($validated);

        return redirect()->route('asprak.tugas.show', $tugas)
            ->with('success', 'Tugas praktikum berhasil dibuat.');
    }

    public function show(TugasPraktikum $tugasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $tugasPraktikum->id_kelas)
            ->exists();

        abort_if(! $diizinkan, 403);

        $tugasPraktikum->load('kelasPraktikum.mataKuliah');

        $pesertaAktif = PesertaPraktikum::with([
            'mahasiswa',
            'pengumpulanTugas' => fn ($q) => $q->where('id_tugas', $tugasPraktikum->id_tugas),
        ])
            ->where('id_kelas', $tugasPraktikum->id_kelas)
            ->where('status_keaktifan', 'Aktif')
            ->orderBy('nim')
            ->get();

        return view('asprak.tugas.show', compact('tugasPraktikum', 'pesertaAktif'));
    }

    public function update(Request $request, TugasPraktikum $tugasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $tugasPraktikum->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        abort_if(! $diizinkan, 403);

        $validated = $request->validate([
            'judul_tugas'    => ['required', 'string', 'max:150'],
            'deskripsi'      => ['nullable', 'string'],
            'tenggat_waktu'  => ['required', 'date'],
            'nilai_maksimal' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $tugasPraktikum->update($validated);

        return back()->with('success', 'Detail tugas praktikum berhasil diperbarui.');
    }

    public function simpanKoreksi(Request $request, TugasPraktikum $tugasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $tugasPraktikum->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        abort_if(! $diizinkan, 403);

        $maxNilai = (float) $tugasPraktikum->nilai_maksimal;

        $validated = $request->validate([
            'koreksi'                   => ['required', 'array'],
            'koreksi.*.nilai_mentah'    => ['nullable', 'numeric', 'min:0', "max:{$maxNilai}"],
            'koreksi.*.catatan_koreksi' => ['nullable', 'string'],
        ], [
            "koreksi.*.nilai_mentah.max" => "Nilai tidak boleh melebihi nilai maksimal ({$maxNilai}).",
        ]);

        DB::transaction(function () use ($tugasPraktikum, $validated) {
            foreach ($validated['koreksi'] as $idPengumpulan => $data) {
                $pengumpulan = PengumpulanTugas::where('id_tugas', $tugasPraktikum->id_tugas)
                    ->where('id_pengumpulan', $idPengumpulan)
                    ->first();

                if ($pengumpulan) {
                    $pengumpulan->update([
                        'nilai_mentah'    => $data['nilai_mentah'] !== '' ? $data['nilai_mentah'] : null,
                        'catatan_koreksi' => $data['catatan_koreksi'] ?? null,
                    ]);
                }
            }
        });

        return back()->with('success', 'Nilai dan catatan koreksi tugas berhasil disimpan.');
    }

    public function rekapNilaiAkhir(KelasPraktikum $kelasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $kelasPraktikum->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        abort_if(! $diizinkan, 403);

        $bobots = $kelasPraktikum->bobotPenilaian()->get();

        $bobotHadir = (float) ($bobots->first(fn ($b) => str_contains(strtolower($b->nama_komponen), 'hadir') || str_contains(strtolower($b->nama_komponen), 'presensi'))?->persentase_bobot ?? 30);
        $bobotTugas = (float) ($bobots->first(fn ($b) => str_contains(strtolower($b->nama_komponen), 'tugas') || str_contains(strtolower($b->nama_komponen), 'praktikum'))?->persentase_bobot ?? 70);

        $totalBobot = $bobotHadir + $bobotTugas;
        if ($totalBobot <= 0) {
            $bobotHadir = 30;
            $bobotTugas = 70;
            $totalBobot = 100;
        }

        $totalPertemuan = $kelasPraktikum->pertemuanPraktikum()->count();
        $tugasKelas = TugasPraktikum::where('id_kelas', $kelasPraktikum->id_kelas)->get();
        $totalTugas = $tugasKelas->count();
        $tugasIds = $tugasKelas->pluck('id_tugas');

        $pesertaList = PesertaPraktikum::where('id_kelas', $kelasPraktikum->id_kelas)
            ->where('status_keaktifan', 'Aktif')
            ->get();

        DB::transaction(function () use ($pesertaList, $totalPertemuan, $tugasKelas, $tugasIds, $totalTugas, $bobotHadir, $bobotTugas, $totalBobot) {
            foreach ($pesertaList as $peserta) {
                // 1. Komponen Kehadiran
                if ($totalPertemuan > 0) {
                    $hadir = PresensiPraktikan::where('id_peserta', $peserta->id_peserta)
                        ->where('status_kehadiran', 'Hadir')
                        ->count();
                    $skorKehadiran = ($hadir / $totalPertemuan) * 100;
                } else {
                    $skorKehadiran = 100;
                }

                // 2. Komponen Tugas
                if ($totalTugas > 0) {
                    $pengumpulans = PengumpulanTugas::where('id_peserta', $peserta->id_peserta)
                        ->whereIn('id_tugas', $tugasIds)
                        ->get()
                        ->keyBy('id_tugas');

                    $akumulasiPersenTugas = 0;
                    foreach ($tugasKelas as $tugas) {
                        $kumpul = $pengumpulans->get($tugas->id_tugas);
                        $maxT = (float) ($tugas->nilai_maksimal ?: 100);
                        $mentah = (float) ($kumpul?->nilai_mentah ?? 0);
                        $akumulasiPersenTugas += min(100, max(0, ($mentah / $maxT) * 100));
                    }
                    $skorTugas = $akumulasiPersenTugas / $totalTugas;
                } else {
                    $skorTugas = 100;
                }

                $totalAngka = round((($skorKehadiran * $bobotHadir) + ($skorTugas * $bobotTugas)) / $totalBobot, 2);

                [$huruf, $status] = match (true) {
                    $totalAngka >= 85 => ['A', 'Lulus'],
                    $totalAngka >= 80 => ['A-', 'Lulus'],
                    $totalAngka >= 75 => ['B+', 'Lulus'],
                    $totalAngka >= 70 => ['B', 'Lulus'],
                    $totalAngka >= 65 => ['B-', 'Lulus'],
                    $totalAngka >= 60 => ['C+', 'Lulus'],
                    $totalAngka >= 55 => ['C', 'Lulus'],
                    default           => ['E', 'Tidak Lulus'],
                };

                NilaiAkhir::updateOrCreate(
                    ['id_peserta' => $peserta->id_peserta],
                    [
                        'total_angka'      => $totalAngka,
                        'nilai_huruf'      => $huruf,
                        'status_kelulusan' => $status,
                    ]
                );
            }
        });

        return redirect()->route('asprak.tugas.index', ['kelas' => $kelasPraktikum->id_kelas])
            ->with('success', "Rekap nilai akhir kelas {$kelasPraktikum->kode_mk} - {$kelasPraktikum->nama_kelas} berhasil dihitung.");
    }

    public function destroy(TugasPraktikum $tugasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $tugasPraktikum->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        abort_if(! $diizinkan, 403);

        $tugasPraktikum->delete();

        return redirect()->route('asprak.tugas.index')
            ->with('success', 'Tugas praktikum berhasil dihapus.');
    }
}