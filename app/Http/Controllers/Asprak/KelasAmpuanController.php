<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\PenugasanAsprak;
use Illuminate\Support\Facades\Auth;

class KelasAmpuanController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa || ! $mahasiswa->is_asprak, 403, 'Akses khusus Asisten Praktikum.');

        $penugasans = PenugasanAsprak::with([
            'kelasPraktikum' => fn ($q) => $q
                ->with(['mataKuliah', 'tahunAkademik', 'dosenKoordinator', 'ruangLaboratorium'])
                ->withCount(['pesertaPraktikum', 'pertemuanPraktikum']),
        ])
            ->where('nim', $mahasiswa->nim)
            ->latest('id_penugasan')
            ->get();

        return view('asprak.kelas.index', compact('mahasiswa', 'penugasans'));
    }

    public function show(KelasPraktikum $kelasPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa || ! $mahasiswa->is_asprak, 403);

        $penugasanSaya = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $kelasPraktikum->id_kelas)
            ->firstOrFail();

        $kelasPraktikum->load([
            'mataKuliah',
            'tahunAkademik',
            'dosenKoordinator',
            'ruangLaboratorium',
            'penugasanAsprak.mahasiswa',
            'pesertaPraktikum' => fn ($q) => $q
                ->with('mahasiswa.programStudi')
                ->orderBy('nim'),
        ]);

        return view('asprak.kelas.show', compact('kelasPraktikum', 'penugasanSaya'));
    }
}