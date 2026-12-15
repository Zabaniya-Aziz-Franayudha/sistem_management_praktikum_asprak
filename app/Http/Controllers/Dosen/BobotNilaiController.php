<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\BobotPenilaian;
use App\Models\KelasPraktikum;
use App\Models\NilaiAkhir;
use App\Models\PengumpulanTugas;
use App\Models\PesertaPraktikum;
use App\Models\PresensiPraktikan;
use App\Models\TugasPraktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BobotNilaiController extends Controller
{
    public function index(Request $request)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403, 'Profil Dosen Koordinator belum terdaftar.');

        $kelasKoordinator = KelasPraktikum::with(['mataKuliah', 'tahunAkademik'])
            ->where('nip', $dosen->nip)
            ->orderByDesc('id_tahun_akademik')
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $kelasTerpilih = null;
        $bobots = collect();
        $pesertas = collect();

        $selectedId = $request->query('kelas') ?? $kelasKoordinator->first()?->id_kelas;

        if ($selectedId) {
            $kelasTerpilih = $kelasKoordinator->firstWhere('id_kelas', (int) $selectedId);

            if ($kelasTerpilih) {
                $bobots = BobotPenilaian::where('id_kelas', $kelasTerpilih->id_kelas)
                    ->orderBy('id_bobot')
                    ->get();

                $pesertas = PesertaPraktikum::with(['mahasiswa', 'nilaiAkhir'])
                    ->where('id_kelas', $kelasTerpilih->id_kelas)
                    ->where('status_keaktifan', 'Aktif')
                    ->orderBy('nim')
                    ->get();
            }
        }

        return view('dosen.bobot-nilai.index', compact(
            'kelasKoordinator',
            'kelasTerpilih',
            'bobots',
            'pesertas'
        ));
    }

    public function storeBobot(Request $request, KelasPraktikum $kelasPraktikum)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen || $kelasPraktikum->nip !== $dosen->nip, 403);

        $validated = $request->validate([
            'nama_komponen'    => ['required', 'string', 'max:100'],
            'persentase_bobot' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $totalSaatIni = (float) BobotPenilaian::where('id_kelas', $kelasPraktikum->id_kelas)
            ->sum('persentase_bobot');

        if (($totalSaatIni + (float) $validated['persentase_bobot']) > 100) {
            return back()->withInput()->withErrors([
                'persentase_bobot' => 'Total persentase bobot pada kelas ini tidak boleh melebihi 100%.',
            ]);
        }

        BobotPenilaian::create([
            'id_kelas'         => $kelasPraktikum->id_kelas,
            'nama_komponen'    => $validated['nama_komponen'],
            'persentase_bobot' => $validated['persentase_bobot'],
        ]);

        return redirect()->route('dosen.bobot-nilai.index', ['kelas' => $kelasPraktikum->id_kelas])
            ->with('success', 'Komponen bobot penilaian berhasil ditambahkan.');
    }

    public function destroyBobot(BobotPenilaian $bobotPenilaian)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen || $bobotPenilaian->kelasPraktikum?->nip !== $dosen->nip, 403);

        $idKelas = $bobotPenilaian->id_kelas;
        $bobotPenilaian->delete();

        return redirect()->route('dosen.bobot-nilai.index', ['kelas' => $idKelas])
            ->with('success', 'Komponen bobot penilaian berhasil dihapus.');
    }

    public function finalisasiNilai(KelasPraktikum $kelasPraktikum)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen || $kelasPraktikum->nip !== $dosen->nip, 403);

        $bobots = BobotPenilaian::where('id_kelas', $kelasPraktikum->id_kelas)->get();
        $totalBobot = (float) $bobots->sum('persentase_bobot');

        if ($bobots->isNotEmpty() && round($totalBobot, 2) !== 100.00) {
            return back()->withErrors([
                'error' => "Total bobot penilaian saat ini {$totalBobot}%. Harap pastikan total bobot tepat 100% sebelum finalisasi.",
            ]);
        }

        $bobotHadir = (float) ($bobots->first(fn ($b) => str_contains(strtolower($b->nama_komponen), 'hadir') || str_contains(strtolower($b->nama_komponen), 'presensi'))?->persentase_bobot ?? 30);
        $bobotTugas = (float) ($bobots->first(fn ($b) => str_contains(strtolower($b->nama_komponen), 'tugas') || str_contains(strtolower($b->nama_komponen), 'praktikum'))?->persentase_bobot ?? 70);

        $pembagi = ($bobotHadir + $bobotTugas) > 0 ? ($bobotHadir + $bobotTugas) : 100;

        $totalPertemuan = $kelasPraktikum->pertemuanPraktikum()->count();
        $tugasKelas = TugasPraktikum::where('id_kelas', $kelasPraktikum->id_kelas)->get();
        $totalTugas = $tugasKelas->count();
        $tugasIds = $tugasKelas->pluck('id_tugas');

        $pesertaList = PesertaPraktikum::where('id_kelas', $kelasPraktikum->id_kelas)
            ->where('status_keaktifan', 'Aktif')
            ->get();

        DB::transaction(function () use ($pesertaList, $totalPertemuan, $tugasKelas, $tugasIds, $totalTugas, $bobotHadir, $bobotTugas, $pembagi) {
            foreach ($pesertaList as $peserta) {
                if ($totalPertemuan > 0) {
                    $hadir = PresensiPraktikan::where('id_peserta', $peserta->id_peserta)
                        ->where('status_kehadiran', 'Hadir')
                        ->count();
                    $skorKehadiran = ($hadir / $totalPertemuan) * 100;
                } else {
                    $skorKehadiran = 100;
                }

                if ($totalTugas > 0) {
                    $pengumpulans = PengumpulanTugas::where('id_peserta', $peserta->id_peserta)
                        ->whereIn('id_tugas', $tugasIds)
                        ->get()
                        ->keyBy('id_tugas');

                    $akumulasi = 0;
                    foreach ($tugasKelas as $tugas) {
                        $kumpul = $pengumpulans->get($tugas->id_tugas);
                        $maxT = (float) ($tugas->nilai_maksimal ?: 100);
                        $mentah = (float) ($kumpul?->nilai_mentah ?? 0);
                        $akumulasi += min(100, max(0, ($mentah / $maxT) * 100));
                    }
                    $skorTugas = $akumulasi / $totalTugas;
                } else {
                    $skorTugas = 100;
                }

                $totalAngka = round((($skorKehadiran * $bobotHadir) + ($skorTugas * $bobotTugas)) / $pembagi, 2);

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

        return redirect()->route('dosen.bobot-nilai.index', ['kelas' => $kelasPraktikum->id_kelas])
            ->with('success', 'Nilai akhir seluruh praktikan pada kelas ini berhasil difinalisasi.');
    }
}