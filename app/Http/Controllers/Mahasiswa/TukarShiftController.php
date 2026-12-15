<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\PengajuanTukarShift;
use App\Models\PesertaPraktikum;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TukarShiftController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        $tahunAktif = TahunAkademik::where('status_aktif', true)->first();

        $kelasDiikuti = PesertaPraktikum::with(['kelasPraktikum.mataKuliah', 'kelasPraktikum.ruangLaboratorium'])
            ->where('nim', $mahasiswa->nim)
            ->where('status_keaktifan', 'Aktif')
            ->when($tahunAktif, fn ($q) => $q->whereHas('kelasPraktikum', fn ($k) => $k->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik)))
            ->get()
            ->pluck('kelasPraktikum')
            ->filter();

        $kodeMkDiikuti = $kelasDiikuti->pluck('kode_mk')->unique()->toArray();
        $idKelasDiikuti = $kelasDiikuti->pluck('id_kelas')->toArray();

        $kelasAlternatif = KelasPraktikum::with(['mataKuliah', 'ruangLaboratorium'])
            ->withCount(['pesertaPraktikum' => fn ($q) => $q->where('status_keaktifan', 'Aktif')])
            ->when($tahunAktif, fn ($q) => $q->where('id_tahun_akademik', $tahunAktif->id_tahun_akademik))
            ->whereIn('kode_mk', $kodeMkDiikuti)
            ->whereNotIn('id_kelas', $idKelasDiikuti)
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $riwayatPengajuan = PengajuanTukarShift::with([
            'kelasAsal.mataKuliah',
            'kelasTujuan.mataKuliah',
        ])
            ->where('nim', $mahasiswa->nim)
            ->latest('id_pengajuan')
            ->get();

        return view('mahasiswa.tukar-shift.index', compact(
            'kelasDiikuti',
            'kelasAlternatif',
            'riwayatPengajuan'
        ));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Profil mahasiswa tidak ditemukan.');

        $validated = $request->validate([
            'id_kelas_asal'   => ['required', 'exists:kelas_praktikum,id_kelas'],
            'id_kelas_tujuan' => ['required', 'exists:kelas_praktikum,id_kelas', 'different:id_kelas_asal'],
            'alasan'          => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'id_kelas_tujuan.different' => 'Kelas tujuan harus berbeda dari kelas asal.',
        ]);

        $terdaftarAsal = PesertaPraktikum::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $validated['id_kelas_asal'])
            ->where('status_keaktifan', 'Aktif')
            ->exists();

        if (! $terdaftarAsal) {
            return back()->withErrors(['id_kelas_asal' => 'Anda tidak terdaftar aktif pada kelas asal yang dipilih.']);
        }

        $kelasAsal = KelasPraktikum::findOrFail($validated['id_kelas_asal']);
        $kelasTujuan = KelasPraktikum::withCount(['pesertaPraktikum' => fn ($q) => $q->where('status_keaktifan', 'Aktif')])
            ->findOrFail($validated['id_kelas_tujuan']);

        if ($kelasAsal->kode_mk !== $kelasTujuan->kode_mk || $kelasAsal->id_tahun_akademik !== $kelasTujuan->id_tahun_akademik) {
            return back()->withErrors([
                'id_kelas_tujuan' => 'Pertukaran shift hanya diperbolehkan antar kelas pada mata kuliah dan semester yang sama.',
            ]);
        }

        $masihPending = PengajuanTukarShift::where('nim', $mahasiswa->nim)
            ->where('id_kelas_asal', $kelasAsal->id_kelas)
            ->where('status_pengajuan', 'Menunggu')
            ->exists();

        if ($masihPending) {
            return back()->withErrors([
                'error' => 'Anda masih memiliki pengajuan tukar shift yang sedang menunggu persetujuan untuk mata kuliah ini.',
            ]);
        }

        if ($kelasTujuan->peserta_praktikum_count >= $kelasTujuan->kuota_kelas) {
            return back()->withErrors([
                'id_kelas_tujuan' => "Kuota kelas tujuan ({$kelasTujuan->nama_kelas}) sudah penuh.",
            ]);
        }

        $bentrok = KelasPraktikum::where('id_tahun_akademik', $kelasTujuan->id_tahun_akademik)
            ->where('id_kelas', '!=', $kelasAsal->id_kelas)
            ->where('hari', $kelasTujuan->hari)
            ->where('jam_mulai', '<', $kelasTujuan->jam_selesai)
            ->where('jam_selesai', '>', $kelasTujuan->jam_mulai)
            ->whereHas('pesertaPraktikum', fn ($q) => $q
                ->where('nim', $mahasiswa->nim)
                ->where('status_keaktifan', 'Aktif'))
            ->first();

        if ($bentrok) {
            return back()->withErrors([
                'id_kelas_tujuan' => "Jadwal kelas tujuan bentrok dengan kelas {$bentrok->kode_mk} ({$bentrok->nama_kelas}) pada hari {$bentrok->hari}.",
            ]);
        }

        PengajuanTukarShift::create([
            'nim'              => $mahasiswa->nim,
            'id_kelas_asal'    => $kelasAsal->id_kelas,
            'id_kelas_tujuan'  => $kelasTujuan->id_kelas,
            'alasan'           => $validated['alasan'],
            'status_pengajuan' => 'Menunggu',
        ]);

        return redirect()->route('mahasiswa.tukar-shift.index')
            ->with('success', 'Pengajuan tukar shift berhasil dikirim dan menunggu persetujuan Dosen Koordinator.');
    }
}