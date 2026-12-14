<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\PrasyaratMk;
use App\Models\ProgramStudi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $query = MataKuliah::with(['programStudi', 'prasyarat.mataKuliahPrasyarat']);

        if ($request->filled('prodi')) {
            $query->where('kode_prodi', $request->prodi);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_mk', 'like', "%{$search}%")
                  ->orWhere('nama_mk', 'like', "%{$search}%");
            });
        }

        $mataKuliahs = $query->orderBy('semester_paket')->orderBy('kode_mk')->paginate(10)->withQueryString();
        $prodis = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.mata-kuliah.index', compact('mataKuliahs', 'prodis'));
    }

    public function create()
    {
        $prodis = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.mata-kuliah.create', compact('prodis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk'    => ['required', 'string', 'max:20', 'alpha_dash', 'unique:mata_kuliah,kode_mk'],
            'kode_prodi' => ['required', 'exists:program_studi,kode_prodi'],
            'nama_mk'    => ['required', 'string', 'max:100'],
            'sks'        => ['required', 'integer', 'min:1', 'max:6'],
            'semester_paket' => ['required', 'integer', 'min:1', 'max:8'],
        ]);

        $validated['kode_mk'] = strtoupper($validated['kode_mk']);

        $mk = MataKuliah::create($validated);

        return redirect()->route('admin.mata-kuliah.edit', $mk)
            ->with('success', 'Mata Kuliah berhasil ditambahkan. Anda dapat menambahkan mata kuliah prasyarat di bawah ini.');
    }

    public function edit(MataKuliah $mataKuliah)
    {
        $mataKuliah->load('prasyarat.mataKuliahPrasyarat');
        $prodis = ProgramStudi::orderBy('nama_prodi')->get();

        // Daftar MK lain yang belum dijadikan prasyarat untuk MK ini
        $existingPrasyaratCodes = $mataKuliah->prasyarat->pluck('kode_mk_prasyarat')->toArray();
        $kandidatPrasyarat = MataKuliah::where('kode_mk', '!=', $mataKuliah->kode_mk)
            ->whereNotIn('kode_mk', $existingPrasyaratCodes)
            ->orderBy('semester_paket')
            ->orderBy('nama_mk')
            ->get();

        return view('admin.mata-kuliah.edit', compact('mataKuliah', 'prodis', 'kandidatPrasyarat'));
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $validated = $request->validate([
            'kode_mk' => [
                'required', 'string', 'max:20', 'alpha_dash',
                Rule::unique('mata_kuliah', 'kode_mk')->ignore($mataKuliah->kode_mk, 'kode_mk'),
            ],
            'kode_prodi' => ['required', 'exists:program_studi,kode_prodi'],
            'nama_mk'    => ['required', 'string', 'max:100'],
            'sks'        => ['required', 'integer', 'min:1', 'max:6'],
            'semester_paket' => ['required', 'integer', 'min:1', 'max:8'],
        ]);

        $validated['kode_mk'] = strtoupper($validated['kode_mk']);

        $mataKuliah->update($validated);

        return redirect()->route('admin.mata-kuliah.index')
            ->with('success', 'Data Mata Kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        try {
            $mataKuliah->delete();

            return redirect()->route('admin.mata-kuliah.index')
                ->with('success', 'Mata Kuliah berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors([
                'error' => 'Mata Kuliah tidak dapat dihapus karena masih menjadi prasyarat MK lain atau sudah memiliki kelas/lowongan.',
            ]);
        }
    }

    public function storePrasyarat(Request $request, MataKuliah $mataKuliah)
    {
        $validated = $request->validate([
            'kode_mk_prasyarat' => [
                'required',
                'exists:mata_kuliah,kode_mk',
                Rule::notIn([$mataKuliah->kode_mk]),
                Rule::unique('prasyarat_mk', 'kode_mk_prasyarat')
                    ->where(fn ($q) => $q->where('kode_mk', $mataKuliah->kode_mk)),
            ],
            'nilai_minimum' => ['required', 'in:A,AB,B,BC,C,D'],
            'keterangan'    => ['nullable', 'string', 'max:255'],
        ], [
            'kode_mk_prasyarat.not_in' => 'Mata kuliah tidak dapat menjadi prasyarat bagi dirinya sendiri.',
            'kode_mk_prasyarat.unique' => 'Mata kuliah prasyarat tersebut sudah terdaftar.',
        ]);

        PrasyaratMk::create([
            'kode_mk'           => $mataKuliah->kode_mk,
            'kode_mk_prasyarat' => $validated['kode_mk_prasyarat'],
            'nilai_minimum'     => $validated['nilai_minimum'],
            'keterangan'        => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('admin.mata-kuliah.edit', $mataKuliah)
            ->with('success', 'Prasyarat mata kuliah berhasil ditambahkan.');
    }

    public function destroyPrasyarat(MataKuliah $mataKuliah, PrasyaratMk $prasyarat)
    {
        if ($prasyarat->kode_mk !== $mataKuliah->kode_mk) {
            abort(404);
        }

        $prasyarat->delete();

        return redirect()->route('admin.mata-kuliah.edit', $mataKuliah)
            ->with('success', 'Prasyarat mata kuliah berhasil dihapus.');
    }
}