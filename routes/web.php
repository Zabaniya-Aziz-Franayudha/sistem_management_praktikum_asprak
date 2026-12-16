<?php

// Auth Controller
use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\KelasPraktikumController;
use App\Http\Controllers\Admin\KriteriaEvaluasiController;
use App\Http\Controllers\Admin\LowonganAsprakController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\RuangLaboratoriumController;
use App\Http\Controllers\Admin\TahunAkademikController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\HonorariumController as AdminHonorariumController;
use App\Http\Controllers\Admin\SertifikatController as AdminSertifikatController;

// Dosen Controllers
use App\Http\Controllers\Dosen\BobotNilaiController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\EvaluasiKinerjaController as DosenEvaluasiKinerjaController;
use App\Http\Controllers\Dosen\InhalBandingController as DosenInhalBandingController;
use App\Http\Controllers\Dosen\PenugasanAsprakController as DosenPenugasanAsprakController;
use App\Http\Controllers\Dosen\SeleksiAsprakController;
use App\Http\Controllers\Dosen\TukarShiftController as DosenTukarShiftController;
use App\Http\Controllers\Dosen\ValidasiPertemuanController;

// Asprak Controllers
use App\Http\Controllers\Asprak\DashboardController as AsprakDashboardController;
use App\Http\Controllers\Asprak\EvaluasiKinerjaController as AsprakEvaluasiKinerjaController;
use App\Http\Controllers\Asprak\HonorariumController as AsprakHonorariumController;
use App\Http\Controllers\Asprak\KelasAmpuanController;
use App\Http\Controllers\Asprak\ModulPraktikumController;
use App\Http\Controllers\Asprak\PertemuanPraktikumController;
use App\Http\Controllers\Asprak\PresensiPraktikumController;
use App\Http\Controllers\Asprak\SertifikatController as AsprakSertifikatController;
use App\Http\Controllers\Asprak\TugasNilaiController;
use App\Http\Controllers\Asprak\TukarShiftController as AsprakTukarShiftController;

// Mahasiswa Controllers
use App\Http\Controllers\Mahasiswa\KelasPraktikanController;
use App\Http\Controllers\Mahasiswa\MahasiswaLowonganController;
use App\Http\Controllers\Mahasiswa\RiwayatNilaiController;
use App\Http\Controllers\Mahasiswa\TukarShiftController as MahasiswaTukarShiftController;
use App\Http\Controllers\Mahasiswa\TugasNilaiController as MahasiswaTugasNilaiController;
use App\Http\Controllers\Mahasiswa\InhalBandingController as MahasiswaInhalBandingController;
use App\Http\Controllers\Mahasiswa\LamaranSayaController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;

// Models
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\RuangLaboratorium;
use App\Models\User;

// Support
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('home');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Route Terautentikasi (Semua Role)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Redirect otomatis jika mengakses /dashboard
    Route::get('/dashboard', function () {
        return match (Auth::user()->role->nama_role ?? '') {
            'admin'     => redirect()->route('admin.dashboard'),
            'dosen'     => redirect()->route('dosen.dashboard'),
            'asprak'    => redirect()->route('asprak.dashboard'),
            'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
            default     => redirect()->route('login'),
        };
    })->name('dashboard');
});

// Group Route Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.index', [
            'totalProdi' => ProgramStudi::count(),
            'totalMk'    => MataKuliah::count(),
            'totalLab'   => RuangLaboratorium::count(),
            'totalUsers' => User::count(),
        ]);
    })->name('dashboard');

    // Manajemen User & Role
    Route::resource('users', UserController::class)->except(['show']);

    // Manajemen Program Studi
    Route::resource('prodi', ProgramStudiController::class)->except(['show']);

    // Manajemen Tahun Akademik
    Route::resource('tahun-akademik', TahunAkademikController::class)->except(['show']);
    Route::patch('tahun-akademik/{tahun_akademik}/aktifkan', [TahunAkademikController::class, 'setAktif'])
        ->name('tahun-akademik.aktifkan');

    // Manajemen Mata Kuliah & Prasyarat
    Route::resource('mata-kuliah', MataKuliahController::class)->except(['show']);
    Route::post('mata-kuliah/{mata_kuliah}/prasyarat', [MataKuliahController::class, 'storePrasyarat'])
        ->name('mata-kuliah.prasyarat.store');
    Route::delete('mata-kuliah/{mata_kuliah}/prasyarat/{prasyarat}', [MataKuliahController::class, 'destroyPrasyarat'])
        ->name('mata-kuliah.prasyarat.destroy');

    // Manajemen Ruang Laboratorium
    Route::resource('ruang-lab', RuangLaboratoriumController::class)
        ->parameters(['ruang-lab' => 'ruangLab'])
        ->except(['show']);

    // Manajemen Kriteria Evaluasi
    Route::resource('kriteria-evaluasi', KriteriaEvaluasiController::class)
        ->parameters(['kriteria-evaluasi' => 'kriteriaEvaluasi'])
        ->except(['show']);

    // Manajemen Pengumuman
    Route::resource('pengumuman', PengumumanController::class)->except(['show']);

    // Manajemen Lowongan & Seleksi Asprak
    Route::resource('lowongan-asprak', LowonganAsprakController::class)
        ->parameters(['lowongan-asprak' => 'lowonganAsprak'])
        ->except(['show']);
    Route::patch('lowongan-asprak/{lowonganAsprak}/status', [LowonganAsprakController::class, 'updateStatus'])
        ->name('lowongan-asprak.status');

    // Manajemen Kelas Praktikum & Penugasan Asprak
    Route::resource('kelas-praktikum', KelasPraktikumController::class)
        ->parameters(['kelas-praktikum' => 'kelasPraktikum'])
        ->except(['show']);
    Route::post('kelas-praktikum/{kelasPraktikum}/asprak', [KelasPraktikumController::class, 'storeAsprak'])
        ->name('kelas-praktikum.asprak.store');
    Route::patch('kelas-praktikum/{kelasPraktikum}/asprak/{penugasan}', [KelasPraktikumController::class, 'updateAsprak'])
        ->name('kelas-praktikum.asprak.update');
    Route::delete('kelas-praktikum/{kelasPraktikum}/asprak/{penugasan}', [KelasPraktikumController::class, 'destroyAsprak'])
        ->name('kelas-praktikum.asprak.destroy');

    // Manajemen Honorarium Asprak
    Route::get('honorarium', [AdminHonorariumController::class, 'index'])->name('honorarium.index');
    Route::post('honorarium/generate', [AdminHonorariumController::class, 'generate'])->name('honorarium.generate');
    Route::patch('honorarium/{honorariumAsprak}/cairkan', [AdminHonorariumController::class, 'cairkan'])->name('honorarium.cairkan');
    Route::delete('honorarium/{honorariumAsprak}', [AdminHonorariumController::class, 'destroy'])->name('honorarium.destroy');

    // Penerbitan Sertifikat Asprak
    Route::get('sertifikat', [AdminSertifikatController::class, 'index'])->name('sertifikat.index');
    Route::post('sertifikat', [AdminSertifikatController::class, 'store'])->name('sertifikat.store');
    Route::delete('sertifikat/{sertifikatAsprak}', [AdminSertifikatController::class, 'destroy'])->name('sertifikat.destroy');
});

// Group Route Dosen Koordinator
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');

    // Seleksi Asprak
    Route::get('seleksi-asprak', [SeleksiAsprakController::class, 'index'])->name('seleksi-asprak.index');
    Route::put('seleksi-asprak/{seleksiAsprak}', [SeleksiAsprakController::class, 'update'])->name('seleksi-asprak.update');

    // Penugasan Asprak ke Kelas/Shift
    Route::get('penugasan-asprak', [DosenPenugasanAsprakController::class, 'index'])->name('penugasan-asprak.index');
    Route::post('penugasan-asprak', [DosenPenugasanAsprakController::class, 'store'])->name('penugasan-asprak.store');
    Route::patch('penugasan-asprak/{penugasanAsprak}', [DosenPenugasanAsprakController::class, 'update'])->name('penugasan-asprak.update');
    Route::delete('penugasan-asprak/{penugasanAsprak}', [DosenPenugasanAsprakController::class, 'destroy'])->name('penugasan-asprak.destroy');

    // Pengajuan Tukar Shift Mahasiswa
    Route::get('tukar-shift', [DosenTukarShiftController::class, 'index'])->name('tukar-shift.index');
    Route::patch('tukar-shift/{pengajuanTukarShift}', [DosenTukarShiftController::class, 'update'])->name('tukar-shift.update');

    // Validasi Pertemuan & Presensi Mengajar Asprak
    Route::get('validasi-pertemuan', [ValidasiPertemuanController::class, 'index'])->name('validasi-pertemuan.index');
    Route::get('validasi-pertemuan/{pertemuanPraktikum}', [ValidasiPertemuanController::class, 'show'])->name('validasi-pertemuan.show');
    Route::patch('validasi-pertemuan/{pertemuanPraktikum}', [ValidasiPertemuanController::class, 'validasiPertemuan'])->name('validasi-pertemuan.update');
    Route::patch('validasi-pertemuan/presensi-asprak/{presensiAsprak}', [ValidasiPertemuanController::class, 'validasiPresensiAsprak'])->name('validasi-pertemuan.presensi-asprak');

    // Bobot Penilaian & Finalisasi Nilai Akhir
    Route::get('bobot-nilai', [BobotNilaiController::class, 'index'])->name('bobot-nilai.index');
    Route::post('bobot-nilai/{kelasPraktikum}', [BobotNilaiController::class, 'storeBobot'])->name('bobot-nilai.store');
    Route::delete('bobot-nilai/komponen/{bobotPenilaian}', [BobotNilaiController::class, 'destroyBobot'])->name('bobot-nilai.destroy');
    Route::post('bobot-nilai/{kelasPraktikum}/finalisasi', [BobotNilaiController::class, 'finalisasiNilai'])->name('bobot-nilai.finalisasi');

    // Evaluasi Kinerja Asprak
    Route::get('evaluasi-asprak', [DosenEvaluasiKinerjaController::class, 'index'])->name('evaluasi-asprak.index');
    Route::post('evaluasi-asprak', [DosenEvaluasiKinerjaController::class, 'store'])->name('evaluasi-asprak.store');

    // Persetujuan Pengajuan Inhal & Banding Nilai
    Route::get('inhal-banding', [DosenInhalBandingController::class, 'index'])->name('inhal-banding.index');
    Route::patch('inhal-banding/inhal/{pengajuanInhal}', [DosenInhalBandingController::class, 'responInhal'])->name('inhal-banding.inhal');
    Route::patch('inhal-banding/banding/{bandingNilai}', [DosenInhalBandingController::class, 'responBanding'])->name('inhal-banding.banding');
});

// Group Route Asisten Praktikum (Asprak)
Route::middleware(['auth', 'role:asprak'])->prefix('asprak')->name('asprak.')->group(function () {
    Route::get('/dashboard', [AsprakDashboardController::class, 'index'])->name('dashboard');

    // Jadwal Penugasan Shift / Kelas Ampuan
    Route::get('kelas', [KelasAmpuanController::class, 'index'])->name('kelas.index');
    Route::get('kelas/{kelasPraktikum}', [KelasAmpuanController::class, 'show'])->name('kelas.show');

    // Modul Praktikum
    Route::get('modul', [ModulPraktikumController::class, 'index'])->name('modul.index');
    Route::get('modul/create', [ModulPraktikumController::class, 'create'])->name('modul.create');
    Route::post('modul', [ModulPraktikumController::class, 'store'])->name('modul.store');
    Route::delete('modul/{modulPraktikum}', [ModulPraktikumController::class, 'destroy'])->name('modul.destroy');

    // Berita Acara & Presensi Praktikan
    Route::get('pertemuan', [PertemuanPraktikumController::class, 'index'])->name('pertemuan.index');
    Route::get('pertemuan/create', [PertemuanPraktikumController::class, 'create'])->name('pertemuan.create');
    Route::post('pertemuan', [PertemuanPraktikumController::class, 'store'])->name('pertemuan.store');
    Route::get('pertemuan/{pertemuanPraktikum}', [PertemuanPraktikumController::class, 'show'])->name('pertemuan.show');
    Route::put('pertemuan/{pertemuanPraktikum}', [PertemuanPraktikumController::class, 'update'])->name('pertemuan.update');
    Route::post('pertemuan/{pertemuanPraktikum}/presensi', [PertemuanPraktikumController::class, 'simpanPresensi'])->name('pertemuan.presensi.store');
    Route::delete('pertemuan/{pertemuanPraktikum}', [PertemuanPraktikumController::class, 'destroy'])->name('pertemuan.destroy');

    // Presensi Mengajar Asprak
    Route::get('presensi-asprak', [PresensiPraktikumController::class, 'index'])->name('presensi-asprak.index');
    Route::post('presensi-asprak', [PresensiPraktikumController::class, 'store'])->name('presensi-asprak.store');

    // Tugas & Koreksi Nilai Praktikan
    Route::get('tugas', [TugasNilaiController::class, 'index'])->name('tugas.index');
    Route::get('tugas/create', [TugasNilaiController::class, 'create'])->name('tugas.create');
    Route::post('tugas', [TugasNilaiController::class, 'store'])->name('tugas.store');
    Route::get('tugas/{tugasPraktikum}', [TugasNilaiController::class, 'show'])->name('tugas.show');
    Route::put('tugas/{tugasPraktikum}', [TugasNilaiController::class, 'update'])->name('tugas.update');
    Route::delete('tugas/{tugasPraktikum}', [TugasNilaiController::class, 'destroy'])->name('tugas.destroy');
    Route::post('tugas/{tugasPraktikum}/koreksi', [TugasNilaiController::class, 'simpanKoreksi'])->name('tugas.koreksi.store');
    Route::post('tugas/kelas/{kelasPraktikum}/rekap-nilai', [TugasNilaiController::class, 'rekapNilaiAkhir'])->name('tugas.rekap-nilai');

    // Pengajuan Tukar Shift Mengajar Asprak
    Route::get('tukar-shift', [AsprakTukarShiftController::class, 'index'])->name('tukar-shift.index');
    Route::post('tukar-shift', [AsprakTukarShiftController::class, 'store'])->name('tukar-shift.store');
    Route::patch('tukar-shift/{pengajuanTukarShift}/respon', [AsprakTukarShiftController::class, 'respon'])->name('tukar-shift.respon');
    Route::delete('tukar-shift/{pengajuanTukarShift}', [AsprakTukarShiftController::class, 'destroy'])->name('tukar-shift.destroy');

    // Honorarium & Rekening Asprak
    Route::get('honorarium', [AsprakHonorariumController::class, 'index'])->name('honorarium.index');
    Route::put('honorarium/rekening', [AsprakHonorariumController::class, 'updateRekening'])->name('honorarium.rekening.update');

    // Sertifikat Asprak
    Route::get('sertifikat', [AsprakSertifikatController::class, 'index'])->name('sertifikat.index');

    // Hasil Evaluasi Kinerja Asprak
    Route::get('evaluasi', [AsprakEvaluasiKinerjaController::class, 'index'])->name('evaluasi.index');
});

// Group Route Mahasiswa / Praktikan
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');

    // Riwayat Nilai Prasyarat
    Route::get('riwayat-nilai', [RiwayatNilaiController::class, 'index'])->name('riwayat-nilai.index');
    Route::post('riwayat-nilai', [RiwayatNilaiController::class, 'store'])->name('riwayat-nilai.store');
    Route::delete('riwayat-nilai/{riwayatNilai}', [RiwayatNilaiController::class, 'destroy'])->name('riwayat-nilai.destroy');

    // Lowongan & Lamaran Asprak
    Route::get('lowongan', [MahasiswaLowonganController::class, 'index'])->name('lowongan.index');
    Route::get('lowongan/{lowonganAsprak}', [MahasiswaLowonganController::class, 'show'])->name('lowongan.show');
    Route::post('lowongan/{lowonganAsprak}/lamar', [MahasiswaLowonganController::class, 'store'])->name('lowongan.lamar');

    // Pendaftaran Kelas Praktikum
    Route::get('kelas-praktikum', [KelasPraktikanController::class, 'index'])->name('kelas-praktikum.index');
    Route::post('kelas-praktikum/{kelasPraktikum}/daftar', [KelasPraktikanController::class, 'store'])->name('kelas-praktikum.daftar');
    Route::delete('kelas-praktikum/{pesertaPraktikum}', [KelasPraktikanController::class, 'destroy'])->name('kelas-praktikum.batal');

    // Pengajuan Tukar Shift
    Route::get('tukar-shift', [MahasiswaTukarShiftController::class, 'index'])->name('tukar-shift.index');
    Route::post('tukar-shift', [MahasiswaTukarShiftController::class, 'store'])->name('tukar-shift.store');

    // Tugas & Nilai Praktikum
    Route::get('tugas', [MahasiswaTugasNilaiController::class, 'index'])->name('tugas.index');
    Route::get('tugas/{tugasPraktikum}', [MahasiswaTugasNilaiController::class, 'show'])->name('tugas.show');
    Route::post('tugas/{tugasPraktikum}/kumpulkan', [MahasiswaTugasNilaiController::class, 'kumpulkan'])->name('tugas.kumpulkan');
    Route::get('nilai', [MahasiswaTugasNilaiController::class, 'nilai'])->name('nilai.index');

    // Pengajuan Inhal & Banding Nilai
    Route::get('inhal-banding', [MahasiswaInhalBandingController::class, 'index'])->name('inhal-banding.index');
    Route::post('inhal-banding/inhal', [MahasiswaInhalBandingController::class, 'storeInhal'])->name('inhal-banding.inhal.store');
    Route::delete('inhal-banding/inhal/{pengajuanInhal}', [MahasiswaInhalBandingController::class, 'destroyInhal'])->name('inhal-banding.inhal.destroy');
    Route::post('inhal-banding/banding', [MahasiswaInhalBandingController::class, 'storeBanding'])->name('inhal-banding.banding.store');

    // Status Lamaran Asprak Saya
    Route::get('status-lamaran', [LamaranSayaController::class, 'index'])->name('status-lamaran.index');
});