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
        abort_if(! $mahasiswa || ! $mahasiswa->is_asprak, 403);

        $totalDiterima = HonorariumAsprak::where('nim', $mahasiswa->nim)
            ->where('status_pencairan', 'Dicairkan')
            ->sum('total_honor');

        $totalMenunggu = HonorariumAsprak::where('nim', $mahasiswa->nim)
            ->whereIn('status_pencairan', ['Draft', 'Diajukan'])
            ->sum('total_honor');

        $sesiValidTotal = PresensiAsprak::where('nim', $mahasiswa->nim)
            ->where('status_validasi', 'Valid')
            ->count();

        $riwayatHonor = HonorariumAsprak::with('tahunAkademik')
            ->where('nim', $mahasiswa->nim)
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->paginate(10);

        return view('asprak.honorarium.index', compact(
            'mahasiswa',
            'totalDiterima',
            'totalMenunggu',
            'sesiValidTotal',
            'riwayatHonor'
        ));
    }

    public function updateRekening(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa || ! $mahasiswa->is_asprak, 403);

        $validated = $request->validate([
            'nama_bank'   => ['required', 'string', 'max:50'],
            'no_rekening' => ['required', 'string', 'max:30'],
        ]);

        $mahasiswa->update($validated);

        return back()->with('success', 'Informasi rekening pencairan honorarium berhasil diperbarui.');
    }
}