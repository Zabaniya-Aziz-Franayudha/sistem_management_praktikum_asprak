<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\EvaluasiKinerja;
use Illuminate\Support\Facades\Auth;

class EvaluasiKinerjaController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $evaluasis = EvaluasiKinerja::with([
            'kelasPraktikum.mataKuliah',
            'kelasPraktikum.tahunAkademik',
            'dosenKoordinator',
            'detailEvaluasi.kriteriaEvaluasi',
        ])
            ->where('nim', $mahasiswa->nim)
            ->orderByDesc('tanggal_evaluasi')
            ->paginate(10);

        $rataRataKeseluruhan = $evaluasis->getCollection()
            ->flatMap(fn ($e) => $e->detailEvaluasi)
            ->avg('skor');

        return view('asprak.evaluasi.index', compact('evaluasis', 'rataRataKeseluruhan'));
    }
}