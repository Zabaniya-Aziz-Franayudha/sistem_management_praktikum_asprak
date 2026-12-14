<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KriteriaEvaluasi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KriteriaEvaluasiController extends Controller
{
    public function index(Request $request)
    {
        $query = KriteriaEvaluasi::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kriteria', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $kriterias = $query->orderBy('id_kriteria')->paginate(10)->withQueryString();

        return view('admin.kriteria-evaluasi.index', compact('kriterias'));
    }

    public function create()
    {
        return view('admin.kriteria-evaluasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kriteria'  => ['required', 'string', 'max:100', 'unique:kriteria_evaluasi,nama_kriteria'],
            'deskripsi'      => ['nullable', 'string'],
            'skala_maksimal' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        KriteriaEvaluasi::create($validated);

        return redirect()->route('admin.kriteria-evaluasi.index')
            ->with('success', 'Kriteria Evaluasi berhasil ditambahkan.');
    }

    public function edit(KriteriaEvaluasi $kriteriaEvaluasi)
    {
        return view('admin.kriteria-evaluasi.edit', compact('kriteriaEvaluasi'));
    }

    public function update(Request $request, KriteriaEvaluasi $kriteriaEvaluasi)
    {
        $validated = $request->validate([
            'nama_kriteria' => [
                'required', 'string', 'max:100',
                Rule::unique('kriteria_evaluasi', 'nama_kriteria')->ignore($kriteriaEvaluasi->id_kriteria, 'id_kriteria'),
            ],
            'deskripsi'      => ['nullable', 'string'],
            'skala_maksimal' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $kriteriaEvaluasi->update($validated);

        return redirect()->route('admin.kriteria-evaluasi.index')
            ->with('success', 'Kriteria Evaluasi berhasil diperbarui.');
    }

    public function destroy(KriteriaEvaluasi $kriteriaEvaluasi)
    {
        try {
            $kriteriaEvaluasi->delete();

            return redirect()->route('admin.kriteria-evaluasi.index')
                ->with('success', 'Kriteria Evaluasi berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors([
                'error' => 'Kriteria Evaluasi tidak dapat dihapus karena sudah digunakan pada riwayat penilaian kinerja Asprak.',
            ]);
        }
    }
}