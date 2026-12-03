<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminComplaintController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Registrasi
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ROUTE MAHASISWA
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    // Dashboard mahasiswa
    Route::get('/mahasiswa/dashboard', [ComplaintController::class, 'dashboard'])
        ->name('mahasiswa.dashboard');

    // Form pengaduan
    Route::get('/mahasiswa/pengaduan/create', [ComplaintController::class, 'create'])
        ->name('mahasiswa.pengaduan.create');

    // Simpan pengaduan
    Route::post('/mahasiswa/pengaduan', [ComplaintController::class, 'store'])
        ->name('mahasiswa.pengaduan.store');

    // Riwayat pengaduan
    Route::get('/mahasiswa/pengaduan', [ComplaintController::class, 'index'])
        ->name('mahasiswa.pengaduan.index');

    // Detail pengaduan
    Route::get('/mahasiswa/pengaduan/{id}', [ComplaintController::class, 'show'])
        ->name('mahasiswa.pengaduan.show');

    // Notifikasi mahasiswa
    Route::get('/mahasiswa/notifikasi', [ComplaintController::class, 'notifications'])
        ->name('mahasiswa.notifications');
});

// ROUTE ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard admin
    Route::get('/admin/dashboard', [AdminComplaintController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Daftar pengaduan
    Route::get('/admin/pengaduan', [AdminComplaintController::class, 'index'])
        ->name('admin.pengaduan.index');

    // Perbarui status dan tanggapan
    Route::put('/admin/pengaduan/{id}', [AdminComplaintController::class, 'update'])
        ->name('admin.pengaduan.update');
});
