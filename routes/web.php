<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Masyarakat;
use App\Http\Controllers\Petugas;
use Illuminate\Support\Facades\Route;

// Halaman depan
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
})->name('home');

// Tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Setelah login, arahkan ke dashboard sesuai role
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            default   => redirect()->route('masyarakat.dashboard'),
        };
    })->name('dashboard');

    // ===== ADMIN =====
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [Admin\LaporanController::class, 'show'])->name('laporan.show');
        Route::post('/laporan/{laporan}/setujui', [Admin\LaporanController::class, 'setujui'])->name('laporan.setujui');
        Route::post('/laporan/{laporan}/tolak', [Admin\LaporanController::class, 'tolak'])->name('laporan.tolak');
        Route::post('/laporan/{laporan}/tugaskan', [Admin\LaporanController::class, 'tugaskan'])->name('laporan.tugaskan');

        Route::resource('kategori', Admin\KategoriController::class)->except(['show']);
        Route::resource('petugas', Admin\PetugasController::class)->except(['show'])->parameters(['petugas' => 'petugas']);

        Route::get('/riwayat', [Admin\LaporanController::class, 'riwayat'])->name('riwayat');
    });

    // ===== MASYARAKAT =====
    Route::middleware('role:masyarakat')->prefix('masyarakat')->name('masyarakat.')->group(function () {
        Route::get('/dashboard', [Masyarakat\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('laporan', Masyarakat\LaporanController::class)->only(['index', 'create', 'store', 'show']);
    });

    // ===== PETUGAS =====
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [Petugas\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/tugas', [Petugas\TugasController::class, 'index'])->name('tugas.index');
        Route::get('/tugas/{laporan}', [Petugas\TugasController::class, 'show'])->name('tugas.show');
        Route::post('/tugas/{laporan}/proses', [Petugas\TugasController::class, 'proses'])->name('tugas.proses');
        Route::post('/tugas/{laporan}/selesai', [Petugas\TugasController::class, 'selesai'])->name('tugas.selesai');
    });
});
