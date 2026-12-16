<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\BandingNilai;
use App\Models\NilaiAkhir;
use App\Models\PengajuanInhal;
use App\Models\PertemuanPraktikum;
use App\Models\PesertaPraktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InhalBandingController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $pesertaIds = PesertaPraktikum::where('nim', $mahasiswa->nim)
            ->where('status_keaktifan', 'Aktif')
            ->pluck('id_peserta')
            ->toArray();

        $kelasIds = PesertaPraktikum::where('nim', $mahasiswa->nim)
            ->where('status_keaktifan', 'Aktif')
            ->pluck('id_kelas')
            ->toArray();

        $pertemuans = PertemuanPraktikum::with(['kelasPraktikum.mataKuliah'])
            ->whereIn('id_kelas', $kelasIds)
            ->orderBy('id_kelas')
            ->orderBy('pertemuan_ke')
            ->get();

        $nilaiAkhirs = NilaiAkhir::with(['pesertaPraktikum.kelasPraktikum.mataKuliah'])
            ->whereIn('id_peserta', $pesertaIds)
            ->get();

        $riwayatInhal = PengajuanInhal::with(['pertemuanPraktikum.kelasPraktikum.mataKuliah'])
            ->where('nim', $mahasiswa->nim)
            ->latest('id_inhal')
            ->get();

        $riwayatBanding = BandingNilai::with(['nilaiAkhir.pesertaPraktikum.kelasPraktikum.mataKuliah'])
            ->whereHas('nilaiAkhir', fn ($q) => $q->whereIn('id_peserta', $pesertaIds))
            ->latest('id_banding')
            ->get();

        return view('mahasiswa.inhal-banding.index', compact(
            'pertemuans',
            'nilaiAkhirs',
            'riwayatInhal',
            'riwayatBanding'
        ));
    }

    public function storeInhal(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $validated = $request->validate([
            'id_pertemuan'    => ['required', 'exists:pertemuan_praktikum,id_pertemuan'],
            'alasan'          => ['required', 'string', 'max:500'],
            'file_bukti_izin' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $pertemuan = PertemuanPraktikum::findOrFail($validated['id_pertemuan']);

        $isPeserta = PesertaPraktikum::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $pertemuan->id_kelas)
            ->where('status_keaktifan', 'Aktif')
            ->exists();

        if (! $isPeserta) {
            return back()->withInput()->withErrors([
                'id_pertemuan' => 'Anda tidak terdaftar sebagai peserta aktif pada kelas pertemuan tersebut.',
            ]);
        }

        $sudahAda = PengajuanInhal::where('nim', $mahasiswa->nim)
            ->where('id_pertemuan', $pertemuan->id_pertemuan)
            ->whereIn('status_persetujuan', ['Menunggu', 'Disetujui'])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'id_pertemuan' => 'Anda sudah memiliki pengajuan inhal aktif untuk pertemuan ini.',
            ]);
        }

        $pathBukti = null;
        if ($request->hasFile('file_bukti_izin')) {
            $pathBukti = $request->file('file_bukti_izin')->store('bukti-inhal', 'public');
        }

        PengajuanInhal::create([
            'nim'                => $mahasiswa->nim,
            'id_pertemuan'       => $pertemuan->id_pertemuan,
            'alasan'             => $validated['alasan'],
            'file_bukti_izin'    => $pathBukti,
            'tanggal_pengajuan'  => now()->toDateString(),
            'status_persetujuan' => 'Menunggu',
        ]);

        return back()->with('success', 'Pengajuan praktikum susulan (inhal) berhasil dikirim.');
    }

    public function destroyInhal(PengajuanInhal $pengajuanInhal)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa || $pengajuanInhal->nim !== $mahasiswa->nim, 403);

        if ($pengajuanInhal->status_persetujuan !== 'Menunggu') {
            return back()->withErrors(['error' => 'Pengajuan yang sudah diproses Dosen tidak dapat dibatalkan.']);
        }

        if ($pengajuanInhal->file_bukti_izin && Storage::disk('public')->exists($pengajuanInhal->file_bukti_izin)) {
            Storage::disk('public')->delete($pengajuanInhal->file_bukti_izin);
        }

        $pengajuanInhal->delete();

        return back()->with('success', 'Pengajuan inhal berhasil dibatalkan.');
    }

    public function storeBanding(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $validated = $request->validate([
            'id_nilai_akhir' => ['required', 'exists:nilai_akhir,id_nilai_akhir'],
            'alasan_banding' => ['required', 'string', 'max:600'],
        ]);

        $nilaiAkhir = NilaiAkhir::with('pesertaPraktikum')
            ->findOrFail($validated['id_nilai_akhir']);

        abort_if($nilaiAkhir->pesertaPraktikum?->nim !== $mahasiswa->nim, 403);

        $sedangProses = BandingNilai::where('id_nilai_akhir', $nilaiAkhir->id_nilai_akhir)
            ->whereIn('status_banding', ['Diajukan', 'Diproses'])
            ->exists();

        if ($sedangProses) {
            return back()->withInput()->withErrors([
                'id_nilai_akhir' => 'Pengajuan banding untuk nilai mata kuliah ini sedang diproses.',
            ]);
        }

        BandingNilai::create([
            'id_nilai_akhir' => $nilaiAkhir->id_nilai_akhir,
            'alasan_banding' => $validated['alasan_banding'],
            'nilai_awal'     => $nilaiAkhir->total_angka,
            'nilai_revisi'   => null,
            'status_banding' => 'Diajukan',
        ]);

        return back()->with('success', 'Pengajuan banding nilai akhir berhasil dikirim ke Dosen Koordinator.');
    }
}