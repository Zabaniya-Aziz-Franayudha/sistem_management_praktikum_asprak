<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\BandingNilai;
use App\Models\KelasPraktikum;
use App\Models\PengajuanInhal;
use App\Models\PresensiPraktikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InhalBandingController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403, 'Profil Dosen Koordinator belum terdaftar.');

        $kelasIds = KelasPraktikum::where('nip', $dosen->nip)
            ->pluck('id_kelas')
            ->toArray();

        $pengajuanInhals = PengajuanInhal::with([
            'mahasiswa',
            'pertemuanPraktikum.kelasPraktikum.mataKuliah',
        ])
            ->whereHas('pertemuanPraktikum', fn ($q) => $q->whereIn('id_kelas', $kelasIds))
            ->latest('id_inhal')
            ->get();

        $bandingNilais = BandingNilai::with([
            'nilaiAkhir.pesertaPraktikum.mahasiswa',
            'nilaiAkhir.pesertaPraktikum.kelasPraktikum.mataKuliah',
        ])
            ->whereHas('nilaiAkhir.pesertaPraktikum', fn ($q) => $q->whereIn('id_kelas', $kelasIds))
            ->latest('id_banding')
            ->get();

        return view('dosen.inhal-banding.index', compact('pengajuanInhals', 'bandingNilais'));
    }

    public function responInhal(Request $request, PengajuanInhal $pengajuanInhal)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        abort_if($pengajuanInhal->pertemuanPraktikum?->kelasPraktikum?->nip !== $dosen->nip, 403);

        $validated = $request->validate([
            'status_persetujuan' => ['required', 'in:Disetujui,Ditolak'],
        ]);

        DB::transaction(function () use ($pengajuanInhal, $validated) {
            $pengajuanInhal->update([
                'status_persetujuan' => $validated['status_persetujuan'],
            ]);

            if ($validated['status_persetujuan'] === 'Disetujui') {
                PresensiPraktikan::where('id_pertemuan', $pengajuanInhal->id_pertemuan)
                    ->whereHas('pesertaPraktikum', fn ($q) => $q->where('nim', $pengajuanInhal->nim))
                    ->update([
                        'status_kehadiran' => 'Hadir',
                        'keterangan'       => 'Inhal Disetujui Dosen',
                    ]);
            }
        });

        return back()->with('success', "Pengajuan inhal berhasil {$validated['status_persetujuan']}.");
    }

    public function responBanding(Request $request, BandingNilai $bandingNilai)
    {
        $dosen = Auth::user()->dosenKoordinator;
        abort_if(! $dosen, 403);

        $peserta = $bandingNilai->nilaiAkhir?->pesertaPraktikum;
        abort_if($peserta?->kelasPraktikum?->nip !== $dosen->nip, 403);

        $validated = $request->validate([
            'status_banding' => ['required', 'in:Diproses,Disetujui,Ditolak'],
            'nilai_revisi'   => ['nullable', 'numeric', 'min:0', 'max:100', 'required_if:status_banding,Disetujui'],
        ], [
            'nilai_revisi.required_if' => 'Masukkan nilai revisi jika pengajuan banding disetujui.',
        ]);

        DB::transaction(function () use ($bandingNilai, $validated) {
            $nilaiRevisi = $validated['status_banding'] === 'Disetujui'
                ? (float) $validated['nilai_revisi']
                : null;

            $bandingNilai->update([
                'status_banding' => $validated['status_banding'],
                'nilai_revisi'   => $nilaiRevisi,
            ]);

            if ($validated['status_banding'] === 'Disetujui' && ! is_null($nilaiRevisi) && $bandingNilai->nilaiAkhir) {
                [$huruf, $status] = match (true) {
                    $nilaiRevisi >= 85 => ['A', 'Lulus'],
                    $nilaiRevisi >= 80 => ['A-', 'Lulus'],
                    $nilaiRevisi >= 75 => ['B+', 'Lulus'],
                    $nilaiRevisi >= 70 => ['B', 'Lulus'],
                    $nilaiRevisi >= 65 => ['B-', 'Lulus'],
                    $nilaiRevisi >= 60 => ['C+', 'Lulus'],
                    $nilaiRevisi >= 55 => ['C', 'Lulus'],
                    default            => ['E', 'Tidak Lulus'],
                };

                $bandingNilai->nilaiAkhir->update([
                    'total_angka'      => $nilaiRevisi,
                    'nilai_huruf'      => $huruf,
                    'status_kelulusan' => $status,
                ]);
            }
        });

        return back()->with('success', "Pengajuan banding nilai telah {$validated['status_banding']}.");
    }
}