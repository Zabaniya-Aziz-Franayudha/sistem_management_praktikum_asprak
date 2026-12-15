<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\SertifikatAsprak;
use Illuminate\Support\Facades\Auth;

class SertifikatController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $sertifikats = SertifikatAsprak::with('tahunAkademik')
            ->where('nim', $mahasiswa->nim)
            ->orderByDesc('tanggal_terbit')
            ->paginate(10);

        return view('asprak.sertifikat.index', compact('mahasiswa', 'sertifikats'));
    }
}