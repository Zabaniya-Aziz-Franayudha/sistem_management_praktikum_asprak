<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\HonorariumAsprak;
use App\Models\PresensiAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HonorariumController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $riwayatHonor = HonorariumAsprak::with('tahunAkademik')
            ->where('nim', $mahasiswa->nim)
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->paginate(12);

        $totalDiterima = HonorariumAsprak::where('nim', $mahasiswa->nim)
            ->where('status_pencairan', 'Sudah Cair')
            ->sum('total_honor');

        $totalMenunggu = HonorariumAsprak::where('nim', $mahasiswa->nim)
            ->where('status_pencairan', '!=', 'Sudah Cair')
            ->sum('total_honor');

        $sesiValidTotal = PresensiAsprak::where('nim', $mahasiswa->nim)
            ->where('status_validasi', 'Valid')
            ->count();

        return view('asprak.honorarium.index', compact(
            'mahasiswa',
            'riwayatHonor',
            'totalDiterima',
            'totalMenunggu',
            'sesiValidTotal'
        ));
    }

    public function updateRekening(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $validated = $request->validate([
            'nama_bank'          => ['required', 'string', 'max:50'],
            'nomor_rekening'     => ['required', 'string', 'max:40'],
            'atas_nama_rekening' => ['required', 'string', 'max:100'],
        ]);

        $mahasiswa->update($validated);

        return back()->with('success', 'Data rekening pencairan honorarium berhasil disimpan.');
    }
}