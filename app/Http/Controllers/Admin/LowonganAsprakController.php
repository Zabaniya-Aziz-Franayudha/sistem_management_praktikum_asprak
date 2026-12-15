<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LowonganAsprak;
use App\Models\MataKuliah;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LowonganAsprakController extends Controller
{
    public function index(Request $request)
    {
        $query = LowonganAsprak::with(['mataKuliah.programStudi', 'tahunAkademik'])
            ->withCount([
                'seleksiAsprak as total_pelamar',
                'seleksiAsprak as total_diterima' => fn ($q) => $q->where('status_seleksi', 'Diterima'),
            ]);

        if ($request->filled('tahun_akademik')) {
            $query->where('id_tahun_akademik', $request->tahun_akademik);
        }

        if ($request->filled('status')) {
            $query->where('status_lowongan', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('mataKuliah', function ($q) use ($search) {
                $q->where('kode_mk', 'like', "%{$search}%")
                  ->orWhere('nama_mk', 'like', "%{$search}%");
            });
        }

        $lowongans = $query->latest('id_lowongan')->paginate(10)->withQueryString();
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')->orderByDesc('tahun')->get();

        return view('admin.lowongan-asprak.index', compact('lowongans', 'tahunAkademiks'));
    }

    public function create()
    {
        $mataKuliahs = MataKuliah::with('programStudi')
            ->orderBy('semester_paket')
            ->orderBy('kode_mk')
            ->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')->orderByDesc('tahun')->get();
        $tahunAktif = TahunAkademik::where('status_aktif', true)->first();

        return view('admin.lowongan-asprak.create', compact('mataKuliahs', 'tahunAkademiks', 'tahunAktif'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk' => [
                'required',
                'exists:mata_kuliah,kode_mk',
                Rule::unique('lowongan_asprak')
                    ->where(fn ($q) => $q->where('id_tahun_akademik', $request->id_tahun_akademik)),
            ],
            'id_tahun_akademik' => ['required', 'exists:tahun_akademik,id_tahun_akademik'],
            'kuota'             => ['required', 'integer', 'min:1', 'max:100'],
            'tanggal_buka'      => ['required', 'date'],
            'tanggal_tutup'     => ['required', 'date', 'after_or_equal:tanggal_buka'],
            'status_lowongan'   => ['required', 'in:Draft,Dibuka,Ditutup'],
        ], [
            'kode_mk.unique'               => 'Lowongan untuk mata kuliah ini pada tahun akademik tersebut sudah terdaftar.',
            'tanggal_tutup.after_or_equal' => 'Tanggal tutup harus sama atau setelah tanggal buka.',
        ]);

        LowonganAsprak::create($validated);

        return redirect()->route('admin.lowongan-asprak.index')
            ->with('success', 'Lowongan Asisten Praktikum berhasil ditambahkan.');
    }

    public function edit(LowonganAsprak $lowonganAsprak)
    {
        $mataKuliahs = MataKuliah::with('programStudi')
            ->orderBy('semester_paket')
            ->orderBy('kode_mk')
            ->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')->orderByDesc('tahun')->get();

        return view('admin.lowongan-asprak.edit', compact('lowonganAsprak', 'mataKuliahs', 'tahunAkademiks'));
    }

    public function update(Request $request, LowonganAsprak $lowonganAsprak)
    {
        $validated = $request->validate([
            'kode_mk' => [
                'required',
                'exists:mata_kuliah,kode_mk',
                Rule::unique('lowongan_asprak')
                    ->where(fn ($q) => $q->where('id_tahun_akademik', $request->id_tahun_akademik))
                    ->ignore($lowonganAsprak->id_lowongan, 'id_lowongan'),
            ],
            'id_tahun_akademik' => ['required', 'exists:tahun_akademik,id_tahun_akademik'],
            'kuota'             => ['required', 'integer', 'min:1', 'max:100'],
            'tanggal_buka'      => ['required', 'date'],
            'tanggal_tutup'     => ['required', 'date', 'after_or_equal:tanggal_buka'],
            'status_lowongan'   => ['required', 'in:Draft,Dibuka,Ditutup'],
        ], [
            'kode_mk.unique'               => 'Lowongan untuk mata kuliah ini pada tahun akademik tersebut sudah terdaftar.',
            'tanggal_tutup.after_or_equal' => 'Tanggal tutup harus sama atau setelah tanggal buka.',
        ]);

        $lowonganAsprak->update($validated);

        return redirect()->route('admin.lowongan-asprak.index')
            ->with('success', 'Data Lowongan Asprak berhasil diperbarui.');
    }

    public function updateStatus(Request $request, LowonganAsprak $lowonganAsprak)
    {
        $validated = $request->validate([
            'status_lowongan' => ['required', 'in:Draft,Dibuka,Ditutup'],
        ]);

        $lowonganAsprak->update(['status_lowongan' => $validated['status_lowongan']]);

        return back()->with('success', "Status lowongan {$lowonganAsprak->kode_mk} diubah menjadi {$validated['status_lowongan']}.");
    }

    public function destroy(LowonganAsprak $lowonganAsprak)
    {
        if ($lowonganAsprak->seleksiAsprak()->exists()) {
            return back()->withErrors([
                'error' => 'Lowongan tidak dapat dihapus karena sudah memiliki pelamar. Ubah status menjadi Ditutup jika pendaftaran selesai.',
            ]);
        }

        $lowonganAsprak->delete();

        return redirect()->route('admin.lowongan-asprak.index')
            ->with('success', 'Lowongan Asprak berhasil dihapus.');
    }
}