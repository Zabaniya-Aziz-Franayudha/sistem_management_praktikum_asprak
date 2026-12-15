<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\DetailEvaluasi;
use App\Models\EvaluasiKinerja;
use App\Models\KelasPraktikum;
use App\Models\KriteriaEvaluasi;
use App\Models\PenugasanAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EvaluasiKinerjaController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403, 'Profil Dosen Koordinator belum terdaftar.');

        $kelasKoordinator = KelasPraktikum::with('mataKuliah')
            ->where('nip', $dosen->nip)
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $kelasIds = $kelasKoordinator->pluck('id_kelas')->toArray();

        $penugasanAspraks = PenugasanAsprak::with(['mahasiswa', 'kelasPraktikum.mataKuliah'])
            ->whereIn('id_kelas', $kelasIds)
            ->where('status_tugas', 'Aktif')
            ->get();

        $kriterias = KriteriaEvaluasi::orderBy('id_kriteria')->get();

        $riwayatEvaluasi = EvaluasiKinerja::with([
            'mahasiswa',
            'kelasPraktikum.mataKuliah',
            'detailEvaluasi.kriteriaEvaluasi',
        ])
            ->where('nip', $dosen->nip)
            ->latest('tanggal_evaluasi')
            ->paginate(10);

        return view('dosen.evaluasi-asprak.index', compact(
            'penugasanAspraks',
            'kriterias',
            'riwayatEvaluasi'
        ));
    }

    public function store(Request $request)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        $validated = $request->validate([
            'id_penugasan'        => ['required', 'exists:penugasan_asprak,id_penugasan'],
            'skor'                => ['required', 'array', 'min:1'],
            'skor.*'              => ['required', 'integer', 'min:0', 'max:100'],
            'komentar_kriteria'   => ['nullable', 'array'],
            'komentar_kriteria.*' => ['nullable', 'string', 'max:255'],
            'komentar_umum'       => ['nullable', 'string'],
        ]);

        $penugasan = PenugasanAsprak::with('kelasPraktikum')
            ->findOrFail($validated['id_penugasan']);

        abort_if($penugasan->kelasPraktikum?->nip !== $dosen->nip, 403);

        DB::transaction(function () use ($dosen, $penugasan, $validated) {
            $evaluasi = EvaluasiKinerja::updateOrCreate(
                [
                    'nim'      => $penugasan->nim,
                    'nip'      => $dosen->nip,
                    'id_kelas' => $penugasan->id_kelas,
                ],
                [
                    'tanggal_evaluasi' => now()->toDateString(),
                    'komentar_umum'    => $validated['komentar_umum'] ?? null,
                ]
            );

            foreach ($validated['skor'] as $idKriteria => $nilaiSkor) {
                DetailEvaluasi::updateOrCreate(
                    [
                        'id_evaluasi' => $evaluasi->id_evaluasi,
                        'id_kriteria' => $idKriteria,
                    ],
                    [
                        'skor'     => $nilaiSkor,
                        'komentar' => $validated['komentar_kriteria'][$idKriteria] ?? null,
                    ]
                );
            }
        });

        return back()->with('success', 'Evaluasi kinerja Asisten Praktikum berhasil disimpan.');
    }
}