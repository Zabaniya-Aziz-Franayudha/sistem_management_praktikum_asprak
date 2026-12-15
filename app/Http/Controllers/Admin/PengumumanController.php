<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengumuman::with('user');

        if ($request->filled('target')) {
            $query->where('target_peran', $request->target);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi_informasi', 'like', "%{$search}%");
            });
        }

        $pengumumans = $query->orderByDesc('tanggal_posting')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'           => ['required', 'string', 'max:150'],
            'isi_informasi'   => ['required', 'string'],
            'target_peran'    => ['required', 'in:Semua,Dosen,Asprak,Mahasiswa'],
            'tanggal_posting' => ['nullable', 'date'],
        ]);

        Pengumuman::create([
            'id_user'         => Auth::id(),
            'judul'           => $validated['judul'],
            'isi_informasi'   => $validated['isi_informasi'],
            'target_peran'    => $validated['target_peran'],
            'tanggal_posting' => $validated['tanggal_posting'] ?? now(),
        ]);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $validated = $request->validate([
            'judul'           => ['required', 'string', 'max:150'],
            'isi_informasi'   => ['required', 'string'],
            'target_peran'    => ['required', 'in:Semua,Dosen,Asprak,Mahasiswa'],
            'tanggal_posting' => ['required', 'date'],
        ]);

        $pengumuman->update($validated);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}