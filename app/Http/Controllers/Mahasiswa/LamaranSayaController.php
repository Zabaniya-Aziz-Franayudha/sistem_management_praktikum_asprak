<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\SeleksiAsprak;
use Illuminate\Support\Facades\Auth;

class LamaranSayaController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $lamarans = SeleksiAsprak::with(['lowonganAsprak.mataKuliah', 'lowonganAsprak.tahunAkademik'])
            ->where('nim', $mahasiswa->nim)
            ->latest('id_seleksi')
            ->paginate(10);

        return view('mahasiswa.status-lamaran.index', compact('mahasiswa', 'lamarans'));
    }
}