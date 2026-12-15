<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\SertifikatAsprak;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    public function index(Request $request)
    {
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')
            ->orderByDesc('id_tahun_akademik')
            ->get();

        $aspraks = Mahasiswa::where('is_asprak', true)
            ->orderBy('nama')
            ->get();

        $query = SertifikatAsprak::with(['mahasiswa', 'tahunAkademik']);

        if ($request->filled('tahun_akademik')) {
            $query->where('id_tahun_akademik', $request->tahun_akademik);
        }

        $sertifikats = $query->latest('tanggal_terbit')
            ->paginate(15)
            ->withQueryString();

        return view('admin.sertifikat.index', compact(
            'tahunAkademiks',
            'aspraks',
            'sertifikats'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'               => ['required', 'exists:mahasiswa,nim'],
            'id_tahun_akademik' => ['required', 'exists:tahun_akademik,id_tahun_akademik'],
            'nomor_sertifikat'  => ['required', 'string', 'max:100', 'unique:sertifikat_asprak,nomor_sertifikat'],
            'tanggal_terbit'    => ['required', 'date'],
            'predikat_kinerja'  => ['required', 'string', 'max:50'],
            'file_sertifikat'   => ['required', 'file', 'mimes:pdf', 'max:4096'],
        ]);

        $pathFile = $request->file('file_sertifikat')->store('sertifikat-asprak', 'public');

        SertifikatAsprak::create([
            'nim'               => $validated['nim'],
            'id_tahun_akademik' => $validated['id_tahun_akademik'],
            'nomor_sertifikat'  => $validated['nomor_sertifikat'],
            'tanggal_terbit'    => $validated['tanggal_terbit'],
            'predikat_kinerja'  => $validated['predikat_kinerja'],
            'file_sertifikat'   => $pathFile,
        ]);

        return back()->with('success', 'Sertifikat Asisten Praktikum berhasil diterbitkan.');
    }

    public function destroy(SertifikatAsprak $sertifikatAsprak)
    {
        if ($sertifikatAsprak->file_sertifikat && Storage::disk('public')->exists($sertifikatAsprak->file_sertifikat)) {
            Storage::disk('public')->delete($sertifikatAsprak->file_sertifikat);
        }

        $sertifikatAsprak->delete();

        return back()->with('success', 'Data sertifikat berhasil dihapus.');
    }
}