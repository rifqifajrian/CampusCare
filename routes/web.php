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

// Dashboard mahasiswa
Route::get('/mahasiswa/dashboard', function () {
    return view('mahasiswa.dashboard');
})->middleware('auth')->name('mahasiswa.dashboard');

// Dashboard admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

// Fitur Pengaduan Mahasiswa
Route::middleware('auth')->group(function () {

    // Menampilkan formulir pengaduan
    Route::get('/mahasiswa/pengaduan/create',
        [ComplaintController::class, 'create']
    )->name('mahasiswa.pengaduan.create');

    // Menyimpan pengaduan
    Route::post('/mahasiswa/pengaduan',
        [ComplaintController::class, 'store']
    )->name('mahasiswa.pengaduan.store');

});