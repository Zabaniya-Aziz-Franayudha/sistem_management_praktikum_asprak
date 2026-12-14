<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramStudiController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramStudi::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_prodi', 'like', "%{$search}%")
                  ->orWhere('nama_prodi', 'like', "%{$search}%");
            });
        }

        $prodis = $query->orderBy('kode_prodi')->paginate(10)->withQueryString();

        return view('admin.prodi.index', compact('prodis'));
    }

    public function create()
    {
        return view('admin.prodi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => ['required', 'string', 'max:20', 'alpha_dash', 'unique:program_studi,kode_prodi'],
            'nama_prodi' => ['required', 'string', 'max:100'],
            'jenjang'    => ['required', 'in:D3,D4,S1,S2,S3'],
        ]);

        $validated['kode_prodi'] = strtoupper($validated['kode_prodi']);

        ProgramStudi::create($validated);

        return redirect()->route('admin.prodi.index')
            ->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudi $prodi)
    {
        return view('admin.prodi.edit', compact('prodi'));
    }

    public function update(Request $request, ProgramStudi $prodi)
    {
        $validated = $request->validate([
            'kode_prodi' => [
                'required', 'string', 'max:20', 'alpha_dash',
                Rule::unique('program_studi', 'kode_prodi')->ignore($prodi->kode_prodi, 'kode_prodi'),
            ],
            'nama_prodi' => ['required', 'string', 'max:100'],
            'jenjang'    => ['required', 'in:D3,D4,S1,S2,S3'],
        ]);

        $validated['kode_prodi'] = strtoupper($validated['kode_prodi']);

        $prodi->update($validated);

        return redirect()->route('admin.prodi.index')
            ->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $prodi)
    {
        try {
            $prodi->delete();

            return redirect()->route('admin.prodi.index')
                ->with('success', 'Program Studi berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors([
                'error' => 'Program Studi tidak dapat dihapus karena masih digunakan oleh data Mahasiswa atau Mata Kuliah.',
            ]);
        }
    }
}