<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RuangLaboratorium;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RuangLaboratoriumController extends Controller
{
    public function index(Request $request)
    {
        $query = RuangLaboratorium::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_lab', 'like', "%{$search}%")
                  ->orWhere('nama_lab', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $ruangLabs = $query->orderBy('kode_lab')->paginate(10)->withQueryString();

        return view('admin.ruang-lab.index', compact('ruangLabs'));
    }

    public function create()
    {
        return view('admin.ruang-lab.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_lab'  => ['required', 'string', 'max:20', 'alpha_dash', 'unique:ruang_laboratorium,kode_lab'],
            'nama_lab'  => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:500'],
            'lokasi'    => ['nullable', 'string', 'max:150'],
        ]);

        $validated['kode_lab'] = strtoupper($validated['kode_lab']);

        RuangLaboratorium::create($validated);

        return redirect()->route('admin.ruang-lab.index')
            ->with('success', 'Ruang Laboratorium berhasil ditambahkan.');
    }

    public function edit(RuangLaboratorium $ruangLab)
    {
        return view('admin.ruang-lab.edit', compact('ruangLab'));
    }

    public function update(Request $request, RuangLaboratorium $ruangLab)
    {
        $validated = $request->validate([
            'kode_lab' => [
                'required', 'string', 'max:20', 'alpha_dash',
                Rule::unique('ruang_laboratorium', 'kode_lab')->ignore($ruangLab->kode_lab, 'kode_lab'),
            ],
            'nama_lab'  => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:500'],
            'lokasi'    => ['nullable', 'string', 'max:150'],
        ]);

        $validated['kode_lab'] = strtoupper($validated['kode_lab']);

        $ruangLab->update($validated);

        return redirect()->route('admin.ruang-lab.index')
            ->with('success', 'Data Ruang Laboratorium berhasil diperbarui.');
    }

    public function destroy(RuangLaboratorium $ruangLab)
    {
        try {
            $ruangLab->delete();

            return redirect()->route('admin.ruang-lab.index')
                ->with('success', 'Ruang Laboratorium berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors([
                'error' => 'Ruang Laboratorium tidak dapat dihapus karena masih digunakan pada jadwal kelas praktikum.',
            ]);
        }
    }
}