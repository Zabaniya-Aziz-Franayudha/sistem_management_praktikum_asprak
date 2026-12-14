<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAkademik;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TahunAkademikController extends Controller
{
    public function index()
    {
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')
            ->orderByDesc('tahun')
            ->orderBy('semester')
            ->paginate(10);

        return view('admin.tahun-akademik.index', compact('tahunAkademiks'));
    }

    public function create()
    {
        return view('admin.tahun-akademik.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => [
                'required', 'string', 'max:20',
                Rule::unique('tahun_akademik')->where(fn ($q) => $q->where('semester', $request->semester)),
            ],
            'semester'     => ['required', 'in:Ganjil,Genap,Pendek'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'tahun.unique' => 'Kombinasi Tahun Akademik dan Semester tersebut sudah terdaftar.',
        ]);

        $isAktif = $request->boolean('status_aktif');

        DB::transaction(function () use ($validated, $isAktif) {
            if ($isAktif) {
                TahunAkademik::where('status_aktif', true)->update(['status_aktif' => false]);
            }

            TahunAkademik::create([
                'tahun'        => $validated['tahun'],
                'semester'     => $validated['semester'],
                'status_aktif' => $isAktif,
            ]);
        });

        return redirect()->route('admin.tahun-akademik.index')
            ->with('success', 'Tahun Akademik berhasil ditambahkan.');
    }

    public function edit(TahunAkademik $tahunAkademik)
    {
        return view('admin.tahun-akademik.edit', compact('tahunAkademik'));
    }

    public function update(Request $request, TahunAkademik $tahunAkademik)
    {
        $validated = $request->validate([
            'tahun' => [
                'required', 'string', 'max:20',
                Rule::unique('tahun_akademik')
                    ->where(fn ($q) => $q->where('semester', $request->semester))
                    ->ignore($tahunAkademik->id_tahun_akademik, 'id_tahun_akademik'),
            ],
            'semester'     => ['required', 'in:Ganjil,Genap,Pendek'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'tahun.unique' => 'Kombinasi Tahun Akademik dan Semester tersebut sudah terdaftar.',
        ]);

        $isAktif = $request->boolean('status_aktif');

        DB::transaction(function () use ($validated, $isAktif, $tahunAkademik) {
            if ($isAktif) {
                TahunAkademik::where('id_tahun_akademik', '!=', $tahunAkademik->id_tahun_akademik)
                    ->update(['status_aktif' => false]);
            }

            $tahunAkademik->update([
                'tahun'        => $validated['tahun'],
                'semester'     => $validated['semester'],
                'status_aktif' => $isAktif,
            ]);
        });

        return redirect()->route('admin.tahun-akademik.index')
            ->with('success', 'Tahun Akademik berhasil diperbarui.');
    }

    public function setAktif(TahunAkademik $tahunAkademik)
    {
        DB::transaction(function () use ($tahunAkademik) {
            TahunAkademik::where('status_aktif', true)->update(['status_aktif' => false]);
            $tahunAkademik->update(['status_aktif' => true]);
        });

        return redirect()->route('admin.tahun-akademik.index')
            ->with('success', "Periode {$tahunAkademik->tahun} ({$tahunAkademik->semester}) ditetapkan sebagai Tahun Akademik aktif.");
    }

    public function destroy(TahunAkademik $tahunAkademik)
    {
        if ($tahunAkademik->status_aktif) {
            return back()->withErrors([
                'error' => 'Tahun Akademik yang sedang aktif tidak dapat dihapus. Aktifkan periode lain terlebih dahulu.',
            ]);
        }

        try {
            $tahunAkademik->delete();

            return redirect()->route('admin.tahun-akademik.index')
                ->with('success', 'Tahun Akademik berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors([
                'error' => 'Tahun Akademik tidak dapat dihapus karena sudah memiliki riwayat kelas, lowongan, atau honorarium.',
            ]);
        }
    }
}