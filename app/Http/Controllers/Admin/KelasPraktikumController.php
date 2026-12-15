<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DosenKoordinator;
use App\Models\KelasPraktikum;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PenugasanAsprak;
use App\Models\RuangLaboratorium;
use App\Models\SeleksiAsprak;
use App\Models\TahunAkademik;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasPraktikumController extends Controller
{
    private const HARI_LIST = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function index(Request $request)
    {
        $query = KelasPraktikum::with([
            'mataKuliah',
            'tahunAkademik',
            'dosenKoordinator',
            'ruangLaboratorium',
            'penugasanAsprak' => fn ($q) => $q
                ->where('status_tugas', 'Aktif')
                ->orderByRaw("FIELD(peran_asisten, 'Koordinator Asprak', 'Asisten Pendamping')")
                ->with('mahasiswa'),
        ])->withCount(['pesertaPraktikum']);

        if ($request->filled('tahun_akademik')) {
            $query->where('id_tahun_akademik', $request->tahun_akademik);
        }

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                  ->orWhere('kode_mk', 'like', "%{$search}%")
                  ->orWhereHas('mataKuliah', fn ($mk) => $mk->where('nama_mk', 'like', "%{$search}%"))
                  ->orWhereHas('dosenKoordinator', fn ($d) => $d->where('nama_dosen', 'like', "%{$search}%"));
            });
        }

        $kelasList = $query->orderByDesc('id_tahun_akademik')
            ->orderBy('kode_mk')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')->orderByDesc('tahun')->get();
        $hariList = self::HARI_LIST;

        return view('admin.kelas-praktikum.index', compact('kelasList', 'tahunAkademiks', 'hariList'));
    }

    public function create()
    {
        $mataKuliahs = MataKuliah::orderBy('semester_paket')->orderBy('kode_mk')->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')->orderByDesc('tahun')->get();
        $tahunAktif = TahunAkademik::where('status_aktif', true)->first();
        $dosens = DosenKoordinator::orderBy('nama_dosen')->get();
        $ruangLabs = RuangLaboratorium::orderBy('kode_lab')->get();
        $hariList = self::HARI_LIST;

        return view('admin.kelas-praktikum.create', compact(
            'mataKuliahs',
            'tahunAkademiks',
            'tahunAktif',
            'dosens',
            'ruangLabs',
            'hariList'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_tahun_akademik' => ['required', 'exists:tahun_akademik,id_tahun_akademik'],
            'kode_mk'           => ['required', 'exists:mata_kuliah,kode_mk'],
            'nip'               => ['required', 'exists:dosen_koordinator,nip'],
            'kode_lab'          => ['required', 'exists:ruang_laboratorium,kode_lab'],
            'nama_kelas'        => [
                'required', 'string', 'max:50',
                Rule::unique('kelas_praktikum')->where(fn ($q) => $q
                    ->where('kode_mk', $request->kode_mk)
                    ->where('id_tahun_akademik', $request->id_tahun_akademik)),
            ],
            'hari'        => ['required', Rule::in(self::HARI_LIST)],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota_kelas' => ['required', 'integer', 'min:1', 'max:200'],
        ], [
            'nama_kelas.unique' => 'Nama kelas tersebut sudah terdaftar pada mata kuliah dan tahun akademik yang sama.',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
        ]);

        // Cek kapasitas ruang laboratorium
        $lab = RuangLaboratorium::find($validated['kode_lab']);
        if ($lab && (int) $validated['kuota_kelas'] > $lab->kapasitas) {
            return back()->withInput()->withErrors([
                'kuota_kelas' => "Kuota kelas ({$validated['kuota_kelas']}) melebihi kapasitas maksimal {$lab->nama_lab} ({$lab->kapasitas} kursi).",
            ]);
        }

        // Cek bentrok jadwal ruang laboratorium
        $bentrok = $this->cekBentrokLab($validated);
        if ($bentrok) {
            return back()->withInput()->withErrors([
                'jam_mulai' => "Jadwal bentrok di {$bentrok->kode_lab} pada hari {$bentrok->hari} dengan kelas {$bentrok->kode_mk} ({$bentrok->nama_kelas}) pukul " . substr($bentrok->jam_mulai, 0, 5) . '–' . substr($bentrok->jam_selesai, 0, 5) . '.',
            ]);
        }

        $kelas = KelasPraktikum::create($validated);

        return redirect()->route('admin.kelas-praktikum.edit', $kelas)
            ->with('success', 'Kelas praktikum berhasil dibuat. Silakan tugaskan Asisten Praktikum di bawah ini.');
    }

    public function edit(KelasPraktikum $kelasPraktikum)
    {
        $kelasPraktikum->load([
            'penugasanAsprak' => fn ($q) => $q
                ->orderByRaw("FIELD(peran_asisten, 'Koordinator Asprak', 'Asisten Pendamping')")
                ->with('mahasiswa.programStudi'),
            'mataKuliah',
            'tahunAkademik',
        ]);

        $mataKuliahs = MataKuliah::orderBy('semester_paket')->orderBy('kode_mk')->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('status_aktif')->orderByDesc('tahun')->get();
        $dosens = DosenKoordinator::orderBy('nama_dosen')->get();
        $ruangLabs = RuangLaboratorium::orderBy('kode_lab')->get();
        $hariList = self::HARI_LIST;

        // Tandai Asprak yang lulus seleksi khusus pada MK & Tahun Akademik kelas ini
        $nimRekomendasi = SeleksiAsprak::where('status_seleksi', 'Diterima')
            ->whereHas('lowonganAsprak', fn ($q) => $q
                ->where('kode_mk', $kelasPraktikum->kode_mk)
                ->where('id_tahun_akademik', $kelasPraktikum->id_tahun_akademik))
            ->pluck('nim')
            ->toArray();

        $sudahDitugaskan = $kelasPraktikum->penugasanAsprak->pluck('nim')->toArray();

        $kandidatAsprak = Mahasiswa::with('programStudi')
            ->where('is_asprak', true)
            ->where('status_asprak', 'Aktif')
            ->whereNotIn('nim', $sudahDitugaskan)
            ->orderBy('nama')
            ->get()
            ->map(function ($mhs) use ($nimRekomendasi) {
                $mhs->lulus_mk_ini = in_array($mhs->nim, $nimRekomendasi);
                return $mhs;
            })
            ->sortByDesc('lulus_mk_ini');

        return view('admin.kelas-praktikum.edit', compact(
            'kelasPraktikum',
            'mataKuliahs',
            'tahunAkademiks',
            'dosens',
            'ruangLabs',
            'hariList',
            'kandidatAsprak'
        ));
    }

    public function update(Request $request, KelasPraktikum $kelasPraktikum)
    {
        $validated = $request->validate([
            'id_tahun_akademik' => ['required', 'exists:tahun_akademik,id_tahun_akademik'],
            'kode_mk'           => ['required', 'exists:mata_kuliah,kode_mk'],
            'nip'               => ['required', 'exists:dosen_koordinator,nip'],
            'kode_lab'          => ['required', 'exists:ruang_laboratorium,kode_lab'],
            'nama_kelas'        => [
                'required', 'string', 'max:50',
                Rule::unique('kelas_praktikum')
                    ->where(fn ($q) => $q
                        ->where('kode_mk', $request->kode_mk)
                        ->where('id_tahun_akademik', $request->id_tahun_akademik))
                    ->ignore($kelasPraktikum->id_kelas, 'id_kelas'),
            ],
            'hari'        => ['required', Rule::in(self::HARI_LIST)],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota_kelas' => ['required', 'integer', 'min:1', 'max:200'],
        ], [
            'nama_kelas.unique' => 'Nama kelas tersebut sudah terdaftar pada mata kuliah dan tahun akademik yang sama.',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
        ]);

        $lab = RuangLaboratorium::find($validated['kode_lab']);
        if ($lab && (int) $validated['kuota_kelas'] > $lab->kapasitas) {
            return back()->withInput()->withErrors([
                'kuota_kelas' => "Kuota kelas ({$validated['kuota_kelas']}) melebihi kapasitas maksimal {$lab->nama_lab} ({$lab->kapasitas} kursi).",
            ]);
        }

        $bentrok = $this->cekBentrokLab($validated, $kelasPraktikum->id_kelas);
        if ($bentrok) {
            return back()->withInput()->withErrors([
                'jam_mulai' => "Jadwal bentrok di {$bentrok->kode_lab} pada hari {$bentrok->hari} dengan kelas {$bentrok->kode_mk} ({$bentrok->nama_kelas}) pukul " . substr($bentrok->jam_mulai, 0, 5) . '–' . substr($bentrok->jam_selesai, 0, 5) . '.',
            ]);
        }

        $kelasPraktikum->update($validated);

        return redirect()->route('admin.kelas-praktikum.index')
            ->with('success', 'Data Kelas Praktikum berhasil diperbarui.');
    }

    public function destroy(KelasPraktikum $kelasPraktikum)
    {
        try {
            $kelasPraktikum->delete();

            return redirect()->route('admin.kelas-praktikum.index')
                ->with('success', 'Kelas Praktikum berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors([
                'error' => 'Kelas Praktikum tidak dapat dihapus karena sudah memiliki peserta, penugasan asprak, atau pertemuan.',
            ]);
        }
    }

    public function storeAsprak(Request $request, KelasPraktikum $kelasPraktikum)
    {
        $validated = $request->validate([
            'nim' => [
                'required',
                'exists:mahasiswa,nim',
                Rule::unique('penugasan_asprak', 'nim')
                    ->where(fn ($q) => $q->where('id_kelas', $kelasPraktikum->id_kelas)),
            ],
            'peran_asisten' => ['required', 'in:Koordinator Asprak,Asisten Pendamping'],
        ], [
            'nim.unique' => 'Asprak tersebut sudah terdaftar pada kelas ini.',
        ]);

        // Cek bentrok jadwal mengajar Asprak yang berstatus Aktif di hari & jam beririsan
        $bentrokAsprak = $this->cekBentrokAsprak($kelasPraktikum, $validated['nim']);
        if ($bentrokAsprak) {
            return back()->withErrors([
                'nim' => "Jadwal Asprak bentrok dengan kelas {$bentrokAsprak->kode_mk} ({$bentrokAsprak->nama_kelas}) pada hari {$bentrokAsprak->hari} pukul " . substr($bentrokAsprak->jam_mulai, 0, 5) . '–' . substr($bentrokAsprak->jam_selesai, 0, 5) . '.',
            ]);
        }

        PenugasanAsprak::create([
            'id_kelas'      => $kelasPraktikum->id_kelas,
            'nim'           => $validated['nim'],
            'peran_asisten' => $validated['peran_asisten'],
            'status_tugas'  => 'Aktif',
        ]);

        return redirect()->route('admin.kelas-praktikum.edit', $kelasPraktikum)
            ->with('success', 'Asisten Praktikum berhasil ditugaskan ke kelas.');
    }

    public function updateAsprak(Request $request, KelasPraktikum $kelasPraktikum, PenugasanAsprak $penugasan)
    {
        if ($penugasan->id_kelas !== $kelasPraktikum->id_kelas) {
            abort(404);
        }

        $validated = $request->validate([
            'peran_asisten' => ['required', 'in:Koordinator Asprak,Asisten Pendamping'],
            'status_tugas'  => ['required', 'in:Aktif,Selesai,Digantikan'],
        ]);

        if ($validated['status_tugas'] === 'Aktif' && $penugasan->status_tugas !== 'Aktif') {
            $bentrokAsprak = $this->cekBentrokAsprak($kelasPraktikum, $penugasan->nim);
            if ($bentrokAsprak) {
                return back()->withErrors([
                    'nim' => "Tidak dapat mengaktifkan kembali karena jadwal Asprak bentrok dengan {$bentrokAsprak->kode_mk} ({$bentrokAsprak->nama_kelas}).",
                ]);
            }
        }

        $penugasan->update($validated);

        return redirect()->route('admin.kelas-praktikum.edit', $kelasPraktikum)
            ->with('success', "Peran/status tugas {$penugasan->mahasiswa->nama} berhasil diperbarui.");
    }

    public function destroyAsprak(KelasPraktikum $kelasPraktikum, PenugasanAsprak $penugasan)
    {
        if ($penugasan->id_kelas !== $kelasPraktikum->id_kelas) {
            abort(404);
        }

        $penugasan->delete();

        return redirect()->route('admin.kelas-praktikum.edit', $kelasPraktikum)
            ->with('success', 'Penugasan Asprak berhasil dibatalkan.');
    }

    private function cekBentrokLab(array $data, ?int $ignoreKelasId = null): ?KelasPraktikum
    {
        return KelasPraktikum::where('id_tahun_akademik', $data['id_tahun_akademik'])
            ->where('kode_lab', $data['kode_lab'])
            ->where('hari', $data['hari'])
            ->when($ignoreKelasId, fn ($q) => $q->where('id_kelas', '!=', $ignoreKelasId))
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->first();
    }

    private function cekBentrokAsprak(KelasPraktikum $kelasPraktikum, string $nim): ?KelasPraktikum
    {
        return KelasPraktikum::where('id_tahun_akademik', $kelasPraktikum->id_tahun_akademik)
            ->where('id_kelas', '!=', $kelasPraktikum->id_kelas)
            ->where('hari', $kelasPraktikum->hari)
            ->where('jam_mulai', '<', $kelasPraktikum->jam_selesai)
            ->where('jam_selesai', '>', $kelasPraktikum->jam_mulai)
            ->whereHas('penugasanAsprak', fn ($q) => $q
                ->where('nim', $nim)
                ->where('status_tugas', 'Aktif'))
            ->first();
    }
}