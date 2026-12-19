<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MakananController;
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

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');