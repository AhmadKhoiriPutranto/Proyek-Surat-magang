<?php

use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EvaluationController as AdminEvaluationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mahasiswa\ApplicationController as MahasiswaApplicationController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use Illuminate\Support\Facades\Route;

// Root entry: Login Mahasiswa langsung di awal (redirect ke dashboard jika sudah login)
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
// Beranda hanya setelah login: tamu diarahkan ke login dan tujuan ini
// disimpan (intended), sehingga setelah login langsung kembali ke beranda.
Route::get('/beranda', [HomeController::class, 'index'])->middleware('auth')->name('beranda');
Route::get('/jadwal-magang', [HomeController::class, 'schedule'])->name('jadwal.magang');

// Student Authentication (separated from Admin)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Admin & Administrasi Login Portal
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
});

// Google OAuth (supports both login & connecting account while signed in)
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Shared authorized document preview & download routes
Route::get('/dokumen/{document}/lihat', [MahasiswaApplicationController::class, 'previewDocument'])
    ->middleware('auth')
    ->name('dokumen.preview');
Route::get('/dokumen/{document}/unduh', [MahasiswaApplicationController::class, 'downloadDocument'])
    ->middleware('auth')
    ->name('dokumen.download');

// Frontend Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pengajuan', [MahasiswaApplicationController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/buat', [MahasiswaApplicationController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [MahasiswaApplicationController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{application}', [MahasiswaApplicationController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{application}/dokumen', [MahasiswaApplicationController::class, 'storeDocument'])->name('pengajuan.dokumen.store');

    Route::get('/dokumen', [MahasiswaApplicationController::class, 'documents'])->name('dokumen.index');
    Route::delete('/dokumen/{document}', [MahasiswaApplicationController::class, 'destroyDocument'])->name('dokumen.destroy');

    Route::get('/interview', [MahasiswaApplicationController::class, 'interviews'])->name('interview.index');
    Route::get('/penilaian', [MahasiswaApplicationController::class, 'evaluations'])->name('penilaian.index');

    Route::get('/profil', [MahasiswaApplicationController::class, 'profile'])->name('profil');
    Route::put('/profil', [MahasiswaApplicationController::class, 'updateProfile'])->name('profil.update');
    Route::post('/auth/google/disconnect', [GoogleAuthController::class, 'disconnect'])->name('auth.google.disconnect');

    // Keep legacy URLs redirecting smoothly
    Route::redirect('/surat', '/pengajuan');
    Route::redirect('/surat/create', '/pengajuan/buat');
});

// Backend Admin & Bagian Administrasi
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,administrasi'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pengajuan', [AdminApplicationController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{application}', [AdminApplicationController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{application}/persetujuan-berkas', [AdminApplicationController::class, 'approveFiles'])->name('pengajuan.persetujuan');
    Route::post('/pengajuan/{application}/interview', [AdminApplicationController::class, 'storeInterview'])->name('pengajuan.interview');
    Route::post('/pengajuan/{application}/keputusan', [AdminApplicationController::class, 'decideInterview'])->name('pengajuan.keputusan');
    Route::post('/pengajuan/{application}/status', [AdminApplicationController::class, 'updateStatus'])->name('pengajuan.status');

    Route::get('/dokumen', [AdminApplicationController::class, 'documents'])->name('dokumen.index');
    Route::post('/dokumen/{document}/review', [AdminApplicationController::class, 'reviewDocument'])->name('dokumen.review');

    Route::get('/interview', [AdminApplicationController::class, 'interviews'])->name('interview.index');
    Route::post('/interview/buat', [AdminApplicationController::class, 'quickSchedule'])->name('interview.store');

    Route::get('/penilaian', [AdminEvaluationController::class, 'index'])->name('penilaian.index');
    Route::get('/penilaian/{application}', [AdminEvaluationController::class, 'edit'])->name('penilaian.edit');
    Route::post('/penilaian/{application}', [AdminEvaluationController::class, 'store'])->name('penilaian.store');

    Route::get('/mahasiswa', [AdminApplicationController::class, 'students'])->name('mahasiswa.index');

    // User management exclusively for Administrator
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('pengguna.index');
        Route::post('/pengguna', [AdminUserController::class, 'store'])->name('pengguna.store');
        Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('pengguna.destroy');
    });
});
