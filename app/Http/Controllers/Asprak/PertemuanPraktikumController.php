<?php

namespace App\Http\Controllers\Asprak;

use App\Http\Controllers\Controller;
use App\Models\KelasPraktikum;
use App\Models\ModulPraktikum;
use App\Models\PenugasanAsprak;
use App\Models\PertemuanPraktikum;
use App\Models\PesertaPraktikum;
use App\Models\PresensiPraktikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PertemuanPraktikumController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $kelasIds = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->pluck('id_kelas')
            ->toArray();

        $query = PertemuanPraktikum::with([
            'kelasPraktikum.mataKuliah',
            'modulPraktikum',
            'presensiAsprak' => fn ($q) => $q->where('nim', $mahasiswa->nim),
        ])
            ->withCount([
                'presensiPraktikan',
                'presensiPraktikan as hadir_count' => fn ($q) => $q->where('status_kehadiran', 'Hadir'),
            ])
            ->whereIn('id_kelas', $kelasIds);

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }

        $pertemuans = $query->orderBy('id_kelas')
            ->orderBy('pertemuan_ke')
            ->paginate(10)
            ->withQueryString();

        $kelasAmpuan = KelasPraktikum::with('mataKuliah')
            ->whereIn('id_kelas', $kelasIds)
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->get();

        return view('asprak.pertemuan.index', compact('pertemuans', 'kelasAmpuan'));
    }

    public function create(Request $request)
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

        $kelasAktifIds = $kelasAktif->pluck('id_kelas')->toArray();

        // Ambil daftar modul dari tabel modul_praktikum untuk kelas yang diampu
        $daftarModul = ModulPraktikum::with('kelasPraktikum')
            ->whereIn('id_kelas', $kelasAktifIds)
            ->orderBy('id_kelas')
            ->orderBy('pertemuan_ke')
            ->get();

        $selectedKelasId = $request->query('kelas');

        return view('asprak.pertemuan.create', compact('kelasAktif', 'daftarModul', 'selectedKelasId'));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $validated = $request->validate([
            'id_modul'            => ['required', 'exists:modul_praktikum,id_modul'],
            'tanggal_pelaksanaan' => ['nullable', 'date'],
            'berita_acara'        => ['nullable', 'string'],
            'status_validasi'     => ['required', 'in:Belum Terlaksana,Menunggu Validasi'],
        ]);

        $modul = ModulPraktikum::findOrFail($validated['id_modul']);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $modul->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        if (! $diizinkan) {
            return back()->withInput()->withErrors([
                'id_modul' => 'Anda tidak terdaftar sebagai Asprak aktif pada kelas modul tersebut.',
            ]);
        }

        // Pastikan pertemuan_ke pada kelas tersebut belum dibuat
        $sudahAda = PertemuanPraktikum::where('id_kelas', $modul->id_kelas)
            ->where('pertemuan_ke', $modul->pertemuan_ke)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'id_modul' => "Sesi pertemuan ke-{$modul->pertemuan_ke} untuk kelas ini sudah pernah dibuat.",
            ]);
        }

        $pertemuan = DB::transaction(function () use ($modul, $validated) {
            $sesi = PertemuanPraktikum::create([
                'id_kelas'            => $modul->id_kelas,
                'id_modul'            => $modul->id_modul,
                'pertemuan_ke'        => $modul->pertemuan_ke,
                'judul_modul'         => $modul->judul_modul,
                'file_modul'          => $modul->file_modul,
                'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'] ?? null,
                'berita_acara'        => $validated['berita_acara'] ?? null,
                'status_validasi'     => $validated['status_validasi'],
            ]);

            $pesertaAktif = PesertaPraktikum::where('id_kelas', $modul->id_kelas)
                ->where('status_keaktifan', 'Aktif')
                ->pluck('id_peserta');

            foreach ($pesertaAktif as $idPeserta) {
                PresensiPraktikan::create([
                    'id_pertemuan'     => $sesi->id_pertemuan,
                    'id_peserta'       => $idPeserta,
                    'status_kehadiran' => 'Hadir',
                    'waktu_catat'      => now(),
                ]);
            }

            return $sesi;
        });

        return redirect()->route('asprak.pertemuan.show', $pertemuan)
            ->with('success', 'Sesi pertemuan berhasil dibuat berdasarkan modul yang dipilih.');
    }

    public function show(PertemuanPraktikum $pertemuanPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $penugasanSaya = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $pertemuanPraktikum->id_kelas)
            ->firstOrFail();

        $pesertaIds = PesertaPraktikum::where('id_kelas', $pertemuanPraktikum->id_kelas)
            ->where('status_keaktifan', 'Aktif')
            ->pluck('id_peserta');

        foreach ($pesertaIds as $idPeserta) {
            PresensiPraktikan::firstOrCreate(
                [
                    'id_pertemuan' => $pertemuanPraktikum->id_pertemuan,
                    'id_peserta'   => $idPeserta,
                ],
                [
                    'status_kehadiran' => 'Hadir',
                    'waktu_catat'      => now(),
                ]
            );
        }

        $pertemuanPraktikum->load([
            'kelasPraktikum.mataKuliah',
            'kelasPraktikum.ruangLaboratorium',
            'modulPraktikum',
            'presensiPraktikan' => fn ($q) => $q
                ->with('pesertaPraktikum.mahasiswa')
                ->orderBy('id_peserta'),
            'presensiAsprak' => fn ($q) => $q->where('nim', $mahasiswa->nim),
        ]);

        $daftarModulKelas = ModulPraktikum::where('id_kelas', $pertemuanPraktikum->id_kelas)
            ->orderBy('pertemuan_ke')
            ->get();

        $presensiAsprakSaya = $pertemuanPraktikum->presensiAsprak->first();

        return view('asprak.pertemuan.show', compact(
            'pertemuanPraktikum',
            'daftarModulKelas',
            'penugasanSaya',
            'presensiAsprakSaya'
        ));
    }

    public function update(Request $request, PertemuanPraktikum $pertemuanPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $pertemuanPraktikum->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        abort_if(! $diizinkan, 403);

        if ($pertemuanPraktikum->status_validasi === 'Tervalidasi') {
            return back()->withErrors(['error' => 'Berita acara yang sudah divalidasi Dosen tidak dapat diubah lagi.']);
        }

        $validated = $request->validate([
            'id_modul'            => [
                'required',
                Rule::exists('modul_praktikum', 'id_modul')->where('id_kelas', $pertemuanPraktikum->id_kelas),
            ],
            'tanggal_pelaksanaan' => ['nullable', 'date'],
            'berita_acara'        => ['nullable', 'string'],
            'status_validasi'     => ['required', 'in:Belum Terlaksana,Menunggu Validasi'],
        ]);

        $modul = ModulPraktikum::findOrFail($validated['id_modul']);

        $pertemuanPraktikum->update([
            'id_modul'            => $modul->id_modul,
            'judul_modul'         => $modul->judul_modul,
            'file_modul'          => $modul->file_modul,
            'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'] ?? null,
            'berita_acara'        => $validated['berita_acara'] ?? null,
            'status_validasi'     => $validated['status_validasi'],
        ]);

        return back()->with('success', 'Berita acara pertemuan berhasil diperbarui.');
    }

    public function simpanPresensi(Request $request, PertemuanPraktikum $pertemuanPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $pertemuanPraktikum->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        abort_if(! $diizinkan, 403);

        $validated = $request->validate([
            'presensi'                    => ['required', 'array'],
            'presensi.*.status_kehadiran' => ['required', 'in:Hadir,Izin,Sakit,Alpa'],
            'presensi.*.keterangan'       => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($pertemuanPraktikum, $validated) {
            foreach ($validated['presensi'] as $idPresensi => $data) {
                PresensiPraktikan::where('id_pertemuan', $pertemuanPraktikum->id_pertemuan)
                    ->where('id_presensi_praktikan', $idPresensi)
                    ->update([
                        'status_kehadiran' => $data['status_kehadiran'],
                        'waktu_catat'      => now(),
                        'keterangan'       => $data['keterangan'] ?? null,
                    ]);
            }
        });

        return back()->with('success', 'Rekap presensi praktikan berhasil disimpan.');
    }

    public function destroy(PertemuanPraktikum $pertemuanPraktikum)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403);

        $diizinkan = PenugasanAsprak::where('nim', $mahasiswa->nim)
            ->where('id_kelas', $pertemuanPraktikum->id_kelas)
            ->where('status_tugas', 'Aktif')
            ->exists();

        abort_if(! $diizinkan, 403);

        if ($pertemuanPraktikum->status_validasi === 'Tervalidasi') {
            return back()->withErrors(['error' => 'Sesi pertemuan yang sudah divalidasi Dosen tidak dapat dihapus.']);
        }

        // Jangan hapus file_modul dari storage karena file dimiliki oleh master modul_praktikum
        $pertemuanPraktikum->delete();

        return redirect()->route('asprak.pertemuan.index')
            ->with('success', 'Sesi pertemuan berhasil dihapus.');
    }
}