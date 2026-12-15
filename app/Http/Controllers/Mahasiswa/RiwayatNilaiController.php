<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\RiwayatNilaiPrasyarat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RiwayatNilaiController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        $riwayatNilais = RiwayatNilaiPrasyarat::with('mataKuliah')
            ->where('nim', $mahasiswa->nim)
            ->orderByDesc('semester_ambil')
            ->orderBy('kode_mk')
            ->get();

        $mataKuliahs = MataKuliah::orderBy('semester_paket')
            ->orderBy('kode_mk')
            ->get();

        return view('mahasiswa.riwayat-nilai.index', compact('mahasiswa', 'riwayatNilais', 'mataKuliahs'));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        $validated = $request->validate([
            'kode_mk' => [
                'required',
                'exists:mata_kuliah,kode_mk',
                Rule::unique('riwayat_nilai_prasyarat')
                    ->where(fn ($q) => $q->where('nim', $mahasiswa->nim)
                        ->where('semester_ambil', $request->semester_ambil)),
            ],
            'nilai_huruf'    => ['required', 'in:A,AB,B,BC,C,D,E'],
            'semester_ambil' => ['required', 'string', 'max:20'],
        ], [
            'kode_mk.unique' => 'Nilai untuk mata kuliah ini pada semester tersebut sudah pernah diinput.',
        ]);

        $konversiAngka = [
            'A'  => 4.00,
            'AB' => 3.50,
            'B'  => 3.00,
            'BC' => 2.50,
            'C'  => 2.00,
            'D'  => 1.00,
            'E'  => 0.00,
        ];

        RiwayatNilaiPrasyarat::create([
            'nim'            => $mahasiswa->nim,
            'kode_mk'        => $validated['kode_mk'],
            'nilai_huruf'    => $validated['nilai_huruf'],
            'nilai_angka'    => $konversiAngka[$validated['nilai_huruf']],
            'semester_ambil' => $validated['semester_ambil'],
        ]);

        return redirect()->route('mahasiswa.riwayat-nilai.index')
            ->with('success', 'Riwayat nilai mata kuliah berhasil disimpan.');
    }

    public function destroy(RiwayatNilaiPrasyarat $riwayatNilai)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        if (! $mahasiswa || $riwayatNilai->nim !== $mahasiswa->nim) {
            abort(403);
        }

        $riwayatNilai->delete();

        return redirect()->route('mahasiswa.riwayat-nilai.index')
            ->with('success', 'Riwayat nilai berhasil dihapus.');
    }
}