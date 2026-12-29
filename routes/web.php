<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MakananController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/makanan');
});

// Hanya penyedia yang sudah login: tambah, ubah, hapus makanan
Route::middleware(['auth', CekRole::class . ':penyedia'])->group(function () {
    Route::resource('makanan', MakananController::class)->except(['index', 'show']);
});

// Semua orang: lihat daftar dan detail
Route::resource('makanan', MakananController::class)->only(['index', 'show']);

// Reservasi (mahasiswa)
Route::middleware('auth')->group(function () {
    Route::post('/makanan/{makanan}/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi/{reservasi}/batal', [ReservasiController::class, 'batal'])->name('reservasi.batal');
});

// Pesanan masuk & konfirmasi (penyedia)
Route::middleware('auth')->group(function () {
    Route::get('/pesanan-masuk', [ReservasiController::class, 'masuk'])->name('reservasi.masuk');
    Route::post('/pesanan-masuk/{reservasi}/konfirmasi', [ReservasiController::class, 'konfirmasi'])->name('reservasi.konfirmasi');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth', CekRole::class . ':admin'])->prefix('admin')->group(function () {
    Route::get('/penyedia', [AdminController::class, 'index'])->name('admin.penyedia');
    Route::patch('/penyedia/{user}/setujui', [AdminController::class, 'setujui'])->name('admin.setujui');
    Route::delete('/penyedia/{user}', [AdminController::class, 'tolak'])->name('admin.tolak');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', CekRole::class . ':admin'])->prefix('admin')->group(function () {
    Route::get('/penyedia', [AdminController::class, 'index'])->name('admin.penyedia');
    Route::patch('/penyedia/{user}/setujui', [AdminController::class, 'setujui'])->name('admin.setujui');
    Route::patch('/penyedia/{user}/tolak', [AdminController::class, 'tolak'])->name('admin.tolak');
    Route::patch('/penyedia/{user}/nonaktifkan', [AdminController::class, 'nonaktifkan'])->name('admin.nonaktifkan');
    Route::patch('/penyedia/{user}/aktifkan', [AdminController::class, 'aktifkan'])->name('admin.aktifkan');
});