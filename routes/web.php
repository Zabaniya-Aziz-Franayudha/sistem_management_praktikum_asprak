<?php
//Controller
use App\Http\Controllers\AuthController;
//Admin Controllers
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\TahunAkademikController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\RuangLaboratoriumController;
use App\Http\Controllers\Admin\KriteriaEvaluasiController;

//Models
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\RuangLaboratorium;
use App\Models\User;

//Support
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Route Tamu (Belum Login)
Route::middleware('guest')->group(function () {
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
            default     => redirect()->route('home'),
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
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('prodi', ProgramStudiController::class)->except(['show']);

    Route::resource('tahun-akademik', TahunAkademikController::class)->except(['show']);
    Route::patch('tahun-akademik/{tahun_akademik}/aktifkan', [TahunAkademikController::class, 'setAktif'])
        ->name('tahun-akademik.aktifkan');

    Route::resource('mata-kuliah', MataKuliahController::class)->except(['show']);
    Route::post('mata-kuliah/{mata_kuliah}/prasyarat', [MataKuliahController::class, 'storePrasyarat'])
        ->name('mata-kuliah.prasyarat.store');
    Route::delete('mata-kuliah/{mata_kuliah}/prasyarat/{prasyarat}', [MataKuliahController::class, 'destroyPrasyarat'])
        ->name('mata-kuliah.prasyarat.destroy');

    Route::resource('ruang-lab', RuangLaboratoriumController::class)
        ->parameters(['ruang-lab' => 'ruangLab'])
        ->except(['show']);

    Route::resource('kriteria-evaluasi', KriteriaEvaluasiController::class)
        ->parameters(['kriteria-evaluasi' => 'kriteriaEvaluasi'])
        ->except(['show']);
});

// Group Route Dosen Koordinator
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dosen.index');
    })->name('dashboard');
});

// Group Route Asisten Praktikum (Asprak)
Route::middleware(['auth', 'role:asprak'])->prefix('asprak')->name('asprak.')->group(function () {
    Route::get('/dashboard', function () {
        return view('asprak.index');
    })->name('dashboard');
});

// Group Route Mahasiswa / Praktikan
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', function () {
        return view('mahasiswa.index');
    })->name('dashboard');
});