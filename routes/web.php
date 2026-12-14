<?php
//Controller
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;

//Models
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\RuangLaboratorium;
use App\Models\User;

//Support
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Landing / Welcome)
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

    // Redirect otomatis jika mengakses /dashboard (misal dari tombol di welcome.blade.php)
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

// 1. Group Route Admin / Laboran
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

    // Tempat route CRUD Master Data (Tahap A) berikutnya:
    // Route::resource('prodi', ProgramStudiController::class);
    // Route::resource('tahun-akademik', TahunAkademikController::class);
    // Route::resource('mata-kuliah', MataKuliahController::class);
    // Route::resource('ruang-lab', RuangLaboratoriumController::class);
    // Route::resource('kriteria-evaluasi', KriteriaEvaluasiController::class);
});

// 2. Group Route Dosen Koordinator
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dosen.index');
    })->name('dashboard');
});

// 3. Group Route Asisten Praktikum (Asprak)
Route::middleware(['auth', 'role:asprak'])->prefix('asprak')->name('asprak.')->group(function () {
    Route::get('/dashboard', function () {
        return view('asprak.index');
    })->name('dashboard');
});

// 4. Group Route Mahasiswa / Praktikan
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', function () {
        return view('mahasiswa.index');
    })->name('dashboard');
});