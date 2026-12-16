<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\Mahasiswa;
use App\Models\PenugasanAsprak;
use App\Models\SeleksiAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenugasanAsprakController extends Controller
{
    public function index(Request $request)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403, 'Profil Dosen Koordinator belum terdaftar.');

        $kelasKoordinator = KelasPraktikum::with(['mataKuliah', 'tahunAkademik'])
            ->where('nip', $dosen->nip)
            ->orderByDesc('id_tahun_akademik')
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $kelasIds = $kelasKoordinator->pluck('id_kelas')->toArray();
        $kodeMks = $kelasKoordinator->pluck('kode_mk')->unique()->toArray();

        $query = PenugasanAsprak::with(['mahasiswa', 'kelasPraktikum.mataKuliah', 'kelasPraktikum.tahunAkademik'])
            ->whereIn('id_kelas', $kelasIds);

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }

        $penugasans = $query->orderBy('id_kelas')
            ->orderBy('peran_asisten')
            ->paginate(12)
            ->withQueryString();

        // Kandidat mahasiswa yang lolos seleksi pada mata kuliah yang dikoordinasi Dosen ini
        $kandidatLolos = SeleksiAsprak::with(['mahasiswa', 'lowonganAsprak.mataKuliah'])
            ->where('status_seleksi', 'Diterima')
            ->whereHas('lowonganAsprak', fn ($q) => $q->whereIn('kode_mk', $kodeMks))
            ->get()
            ->unique('nim');

        return view('dosen.penugasan-asprak.index', compact(
            'kelasKoordinator',
            'penugasans',
            'kandidatLolos'
        ));
    }

    public function store(Request $request)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        $validated = $request->validate([
            'id_kelas'      => ['required', 'exists:kelas_praktikum,id_kelas'],
            'nim'           => ['required', 'exists:mahasiswa,nim'],
            'peran_asisten' => ['required', 'in:Koordinator Asprak,Asisten Pendamping'],
        ]);

        $kelas = KelasPraktikum::where('id_kelas', $validated['id_kelas'])
            ->where('nip', $dosen->nip)
            ->firstOrFail();

        $sudahAda = PenugasanAsprak::where('id_kelas', $kelas->id_kelas)
            ->where('nim', $validated['nim'])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'nim' => 'Mahasiswa tersebut sudah ditugaskan pada kelas/shift ini.',
            ]);
        }

        DB::transaction(function () use ($kelas, $validated) {
            PenugasanAsprak::create([
                'id_kelas'      => $kelas->id_kelas,
                'nim'           => $validated['nim'],
                'peran_asisten' => $validated['peran_asisten'],
                'status_tugas'  => 'Aktif',
            ]);

            $mhs = Mahasiswa::with('user')->where('nim', $validated['nim'])->first();
            if ($mhs && ! $mhs->is_asprak) {
                $mhs->update(['is_asprak' => true]);
            }
        });

        return back()->with('success', 'Penugasan Asisten Praktikum berhasil ditambahkan.');
    }

    public function update(Request $request, PenugasanAsprak $penugasanAsprak)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        abort_if($penugasanAsprak->kelasPraktikum?->nip !== $dosen->nip, 403);

        $validated = $request->validate([
            'peran_asisten' => ['required', 'in:Koordinator Asprak,Asisten Pendamping'],
            'status_tugas'  => ['required', 'in:Aktif,Selesai,Digantikan'],
        ]);

        $penugasanAsprak->update($validated);

        return back()->with('success', 'Status & peran penugasan Asprak berhasil diperbarui.');
    }

    public function destroy(PenugasanAsprak $penugasanAsprak)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        abort_if($penugasanAsprak->kelasPraktikum?->nip !== $dosen->nip, 403);

        $penugasanAsprak->delete();

        return back()->with('success', 'Penugasan Asprak berhasil dihapus dari kelas.');
    }
}