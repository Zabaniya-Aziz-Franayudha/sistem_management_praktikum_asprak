<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\PertemuanPraktikum;
use App\Models\PresensiAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValidasiPertemuanController extends Controller
{
    public function index(Request $request)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403, 'Profil Dosen Koordinator belum terdaftar.');

        $kelasKoordinator = KelasPraktikum::with('mataKuliah')
            ->where('nip', $dosen->nip)
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $kelasIds = $kelasKoordinator->pluck('id_kelas')->toArray();

        $query = PertemuanPraktikum::with([
            'kelasPraktikum.mataKuliah',
            'modulPraktikum',
            'presensiAsprak.mahasiswa',
        ])
            ->withCount([
                'presensiPraktikan',
                'presensiPraktikan as hadir_count' => fn ($q) => $q->where('status_kehadiran', 'Hadir'),
            ])
            ->whereIn('id_kelas', $kelasIds);

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }

        if ($request->filled('status')) {
            $query->where('status_validasi', $request->status);
        }

        $pertemuans = $query->orderByRaw("FIELD(status_validasi, 'Menunggu Validasi', 'Tervalidasi', 'Belum Terlaksana')")
            ->orderBy('id_kelas')
            ->orderBy('pertemuan_ke')
            ->paginate(12)
            ->withQueryString();

        return view('dosen.validasi-pertemuan.index', compact('pertemuans', 'kelasKoordinator'));
    }

    public function show(PertemuanPraktikum $pertemuanPraktikum)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        abort_if($pertemuanPraktikum->kelasPraktikum?->nip !== $dosen->nip, 403);

        $pertemuanPraktikum->load([
            'kelasPraktikum.mataKuliah',
            'kelasPraktikum.ruangLaboratorium',
            'modulPraktikum',
            'presensiAsprak.mahasiswa',
            'presensiPraktikan.pesertaPraktikum.mahasiswa',
        ]);

        return view('dosen.validasi-pertemuan.show', compact('pertemuanPraktikum'));
    }

    public function validasiPertemuan(Request $request, PertemuanPraktikum $pertemuanPraktikum)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        abort_if($pertemuanPraktikum->kelasPraktikum?->nip !== $dosen->nip, 403);

        $validated = $request->validate([
            'status_validasi' => ['required', 'in:Tervalidasi,Menunggu Validasi,Belum Terlaksana'],
        ]);

        $pertemuanPraktikum->update([
            'status_validasi' => $validated['status_validasi'],
        ]);

        return back()->with('success', "Status berita acara pertemuan ke-{$pertemuanPraktikum->pertemuan_ke} diubah menjadi {$validated['status_validasi']}.");
    }

    public function validasiPresensiAsprak(Request $request, PresensiAsprak $presensiAsprak)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        abort_if($presensiAsprak->pertemuanPraktikum?->kelasPraktikum?->nip !== $dosen->nip, 403);

        $validated = $request->validate([
            'status_validasi' => ['required', 'in:Valid,Ditolak,Menunggu'],
        ]);

        $presensiAsprak->update([
            'status_validasi' => $validated['status_validasi'],
        ]);

        return back()->with('success', "Presensi mengajar Asprak {$presensiAsprak->nim} diperbarui menjadi {$validated['status_validasi']}.");
    }
}