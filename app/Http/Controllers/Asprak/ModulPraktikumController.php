<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\ModulPraktikum;
use App\Models\PenugasanAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ModulPraktikumController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $kelasAmpuanIds = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->pluck('id_kelas')
            ->toArray();

        $query = ModulPraktikum::with(['kelasPraktikum.mataKuliah', 'kelasPraktikum.tahunAkademik'])
            ->whereIn('id_kelas', $kelasAmpuanIds);

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }

        $moduls = $query->orderBy('id_kelas')
            ->orderBy('pertemuan_ke')
            ->paginate(10)
            ->withQueryString();

        $kelasAmpuan = KelasPraktikum::with(['mataKuliah', 'tahunAkademik'])
            ->whereIn('id_kelas', $kelasAmpuanIds)
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        return view('asprak.modul.index', compact('moduls', 'kelasAmpuan'));
    }

    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $kelasAktif = KelasPraktikum::with(['mataKuliah', 'tahunAkademik'])
            ->whereHas('penugasanAsprak', fn ($q) => $q
                ->where('nim', $mahasiswa->nim)
                ->where('status_tugas', 'Aktif'))
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        return view('asprak.modul.create', compact('kelasAktif'));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $request->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        if (! $diizinkan) {
            return back()->withInput()->withErrors([
                'id_kelas' => 'Anda tidak terdaftar sebagai Asprak aktif pada kelas yang dipilih.',
            ]);
        }

        $validated = $request->validate([
            'id_kelas'     => ['required', 'exists:kelas_praktikum,id_kelas'],
            'pertemuan_ke' => ['required', 'integer', 'min:1', 'max:20'],
            'judul_modul'  => ['required', 'string', 'max:150'],
            'deskripsi'    => ['nullable', 'string'],
            'file_modul'   => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip', 'max:10240'],
        ], [
            'file_modul.max' => 'Ukuran file modul maksimal 10 MB.',
        ]);

        $existing = ModulPraktikum::where('id_kelas', $validated['id_kelas'])
            ->where('pertemuan_ke', $validated['pertemuan_ke'])
            ->first();

        if ($existing?->file_modul && Storage::disk('public')->exists($existing->file_modul)) {
            Storage::disk('public')->delete($existing->file_modul);
        }

        $pathFile = $request->file('file_modul')->store('modul-praktikum', 'public');

        ModulPraktikum::updateOrCreate(
            [
                'id_kelas'     => $validated['id_kelas'],
                'pertemuan_ke' => $validated['pertemuan_ke'],
            ],
            [
                'judul_modul' => $validated['judul_modul'],
                'deskripsi'   => $validated['deskripsi'] ?? null,
                'file_modul'  => $pathFile,
            ]
        );

        return redirect()->route('asprak.modul.index')
            ->with('success', 'Modul praktikum berhasil disimpan.');
    }

    public function destroy(ModulPraktikum $modulPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $modulPraktikum->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        abort_if(! $diizinkan, 403);

        if ($modulPraktikum->file_modul && Storage::disk('public')->exists($modulPraktikum->file_modul)) {
            Storage::disk('public')->delete($modulPraktikum->file_modul);
        }

        $modulPraktikum->delete();

        return redirect()->route('asprak.modul.index')
            ->with('success', 'Modul praktikum berhasil dihapus.');
    }
}