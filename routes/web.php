<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Halaman registrasi
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Proses logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/mahasiswa/dashboard', [ComplaintController::class, 'dashboard'])
    ->middleware('auth')
    ->name('mahasiswa.dashboard');

// Dashboard admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

Route::middleware('auth')->group(function () {

    // Halaman formulir pengaduan
    Route::get('/mahasiswa/pengaduan/create', [ComplaintController::class, 'create'])
        ->name('mahasiswa.pengaduan.create');

    // Proses menyimpan pengaduan
    Route::post('/mahasiswa/pengaduan', [ComplaintController::class, 'store'])
        ->name('mahasiswa.pengaduan.store');

    // Halaman riwayat pengaduan
    Route::get('/mahasiswa/pengaduan', [ComplaintController::class, 'index'])
        ->name('mahasiswa.pengaduan.index');

        // Halaman detail pengaduan
    Route::get('/mahasiswa/pengaduan/{id}', [ComplaintController::class, 'show'])
        ->name('mahasiswa.pengaduan.show');

});