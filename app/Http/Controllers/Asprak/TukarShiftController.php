<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\PengajuanTukarShift;
use App\Models\PenugasanAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TukarShiftController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        // Kelas aktif milik Asprak ini
        $kelasSaya = KelasPraktikum::with('mataKuliah')
            ->whereHas('penugasanAsprak', fn ($q) => $q
                ->where('nim', $mahasiswa->nim)
                ->where('status_tugas', 'Aktif'))
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        $kodeMkSaya = $kelasSaya->pluck('kode_mk')->unique()->toArray();

        // Daftar penugasan Asprak lain di mata kuliah yang sama sebagai kandidat pengganti
        $kandidatPengganti = PenugasanAsprak::with(['mahasiswa', 'kelasPraktikum.mataKuliah'])
            ->where('nim', '!=', $mahasiswa->nim)
            ->where('status_tugas', 'Aktif')
            ->whereHas('kelasPraktikum', fn ($q) => $q->whereIn('kode_mk', $kodeMkSaya))
            ->get();

        // Riwayat pengajuan keluar (saya sebagai pengaju Asprak)
        $pengajuanSaya = PengajuanTukarShift::with([
            'pengganti',
            'kelasAsal.mataKuliah',
            'kelasTujuan.mataKuliah',
        ])
            ->whereNotNull('nim_pengganti')
            ->where('nim_pengaju', $mahasiswa->nim)
            ->latest('id_tukar_shift')
            ->get();

        // Permintaan masuk (saya ditunjuk sebagai Asprak pengganti)
        $permintaanMasuk = PengajuanTukarShift::with([
            'pengaju',
            'kelasAsal.mataKuliah',
            'kelasTujuan.mataKuliah',
        ])
            ->where('nim_pengganti', $mahasiswa->nim)
            ->latest('id_tukar_shift')
            ->get();

        return view('asprak.tukar-shift.index', compact(
            'kelasSaya',
            'kandidatPengganti',
            'pengajuanSaya',
            'permintaanMasuk'
        ));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $validated = $request->validate([
            'id_kelas_asal'       => ['required', 'exists:kelas_praktikum,id_kelas'],
            'penugasan_pengganti' => ['required', 'exists:penugasan_asprak,id_penugasan'],
            'jenis_tukar'         => ['nullable', 'in:Tukar Permanen,Tukar Sementara / Pengganti'],
            'alasan'              => ['required', 'string', 'max:500'],
        ]);

        // Pastikan kelas asal benar-benar diampu oleh Asprak ini
        $tugasAsal = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $validated['id_kelas_asal'])
            ->where('status_tugas', 'Aktif')
            ->first();

        if (! $tugasAsal) {
            return back()->withInput()->withErrors([
                'id_kelas_asal' => 'Anda tidak terdaftar aktif pada shift kelas asal tersebut.',
            ]);
        }

        $tugasTujuan = PenugasanAsprak::with('kelasPraktikum')
            ->where('id_penugasan', $validated['penugasan_pengganti'])
            ->where('status_tugas', 'Aktif')
            ->firstOrFail();

        if ($tugasTujuan->nim === $mahasiswa->nim) {
            return back()->withInput()->withErrors([
                'penugasan_pengganti' => 'Anda tidak dapat mengajukan tukar shift dengan diri sendiri.',
            ]);
        }

        $kelasAsal = KelasPraktikum::findOrFail($validated['id_kelas_asal']);

        if ($kelasAsal->kode_mk !== $tugasTujuan->kelasPraktikum->kode_mk) {
            return back()->withInput()->withErrors([
                'penugasan_pengganti' => 'Tukar shift hanya dapat dilakukan pada mata kuliah praktikum yang sama.',
            ]);
        }

        $jenisTukar = $validated['jenis_tukar']
            ?? ($kelasAsal->id_kelas !== $tugasTujuan->id_kelas ? 'Tukar Permanen' : 'Tukar Sementara / Pengganti');

        PengajuanTukarShift::create([
            'nim_pengaju'        => $mahasiswa->nim,
            'nim_pengganti'      => $tugasTujuan->nim,
            'id_kelas_asal'      => $kelasAsal->id_kelas,
            'id_kelas_tujuan'    => $tugasTujuan->id_kelas,
            'jenis_tukar'        => $jenisTukar,
            'alasan'             => $validated['alasan'],
            'tanggal_pengajuan'  => now()->toDateString(),
            'status_persetujuan' => 'Menunggu',
        ]);

        return back()->with('success', 'Pengajuan tukar shift berhasil dikirim ke rekan Asprak pengganti.');
    }

    public function respon(Request $request, PengajuanTukarShift $pengajuanTukarShift)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        abort_if($pengajuanTukarShift->nim_pengganti !== $mahasiswa->nim, 403);

        if ($pengajuanTukarShift->status_persetujuan !== 'Menunggu') {
            return back()->withErrors(['error' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'aksi' => ['required', 'in:Disetujui,Ditolak'],
        ]);

        DB::transaction(function () use ($pengajuanTukarShift, $validated) {
            $pengajuanTukarShift->update([
                'status_persetujuan' => $validated['aksi'],
            ]);

            // Jika disetujui dan kelas berbeda (tukar permanen), tukar id_kelas pada penugasan_asprak aktif
            if ($validated['aksi'] === 'Disetujui' && $pengajuanTukarShift->id_kelas_asal !== $pengajuanTukarShift->id_kelas_tujuan) {
                $tugasPengaju = PenugasanAsprak::where('nim', $pengajuanTukarShift->nim_pengaju)
                    ->where('id_kelas', $pengajuanTukarShift->id_kelas_asal)
                    ->where('status_tugas', 'Aktif')
                    ->first();

                $tugasPengganti = PenugasanAsprak::where('nim', $pengajuanTukarShift->nim_pengganti)
                    ->where('id_kelas', $pengajuanTukarShift->id_kelas_tujuan)
                    ->where('status_tugas', 'Aktif')
                    ->first();

                if ($tugasPengaju && $tugasPengganti) {
                    $tugasPengaju->update(['id_kelas' => $pengajuanTukarShift->id_kelas_tujuan]);
                    $tugasPengganti->update(['id_kelas' => $pengajuanTukarShift->id_kelas_asal]);
                }
            }
        });

        return back()->with('success', "Pengajuan tukar shift telah {$validated['aksi']}.");
    }

    public function destroy(PengajuanTukarShift $pengajuanTukarShift)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        abort_if(
            is_null($pengajuanTukarShift->nim_pengganti) ||
            $pengajuanTukarShift->nim_pengaju !== $mahasiswa->nim,
            403
        );

        if ($pengajuanTukarShift->status_persetujuan !== 'Menunggu') {
            return back()->withErrors(['error' => 'Pengajuan yang sudah diproses tidak dapat dibatalkan.']);
        }

        $pengajuanTukarShift->delete();

        return back()->with('success', 'Pengajuan tukar shift dibatalkan.');
    }
}