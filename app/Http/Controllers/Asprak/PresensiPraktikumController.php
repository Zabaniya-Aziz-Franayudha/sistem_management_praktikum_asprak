<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\PenugasanAsprak;
use App\Models\PertemuanPraktikum;
use App\Models\PresensiAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresensiPraktikumController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa || ! $mahasiswa->is_asprak, 403);

        $kelasAktifIds = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('status_tugas', 'Aktif')
            ->pluck('id_kelas');

        $daftarPertemuan = PertemuanPraktikum::with('kelasPraktikum.mataKuliah')
            ->whereIn('id_kelas', $kelasAktifIds)
            ->orderBy('id_kelas')
            ->orderBy('pertemuan_ke')
            ->get();

        $riwayatPresensi = PresensiAsprak::with('pertemuanPraktikum.kelasPraktikum.mataKuliah')
            ->where('nim', $mahasiswa->nim)
            ->latest('id_presensi_asprak')
            ->paginate(12);

        $totalValid = PresensiAsprak::where('nim', $mahasiswa->nim)
            ->where('status_validasi', 'Valid')
            ->count();

        return view('asprak.presensi-asprak.index', compact(
            'daftarPertemuan',
            'riwayatPresensi',
            'totalValid'
        ));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa || ! $mahasiswa->is_asprak, 403);

        $validated = $request->validate([
            'id_pertemuan' => ['required', 'exists:pertemuan_praktikum,id_pertemuan'],
            'jam_masuk'    => ['required', 'date_format:H:i'],
            'jam_keluar'   => ['required', 'date_format:H:i', 'after_or_equal:jam_masuk'],
        ], [
            'jam_keluar.after_or_equal' => 'Jam keluar tidak boleh lebih awal dari jam masuk.',
        ]);

        $pertemuan = PertemuanPraktikum::findOrFail($validated['id_pertemuan']);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $pertemuan->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        if (! $diizinkan) {
            return back()->withErrors([
                'id_pertemuan' => 'Anda tidak terdaftar sebagai Asprak aktif pada kelas pertemuan tersebut.',
            ]);
        }

        $existing = PresensiAsprak::where('id_pertemuan', $pertemuan->id_pertemuan)
            ->where('nim', $mahasiswa->nim)
            ->first();

        if ($existing && $existing->status_validasi === 'Valid') {
            return back()->withErrors([
                'error' => 'Presensi pada sesi ini sudah divalidasi oleh Dosen dan tidak dapat diubah.',
            ]);
        }

        PresensiAsprak::updateOrCreate(
            [
                'id_pertemuan' => $pertemuan->id_pertemuan,
                'nim'          => $mahasiswa->nim,
            ],
            [
                'jam_masuk'       => $validated['jam_masuk'],
                'jam_keluar'      => $validated['jam_keluar'],
                'status_validasi' => 'Menunggu',
            ]
        );

        return back()->with('success', 'Presensi mengajar berhasil dikirim dan menunggu validasi Dosen Koordinator.');
    }
}