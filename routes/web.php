<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\PenilaianResepController;
use App\Http\Controllers\FavoritResepController;
use App\Http\Middleware\IsGuest;
use App\Http\Middleware\IsLoggedIn;
use App\Http\Middleware\IsAdmin;

// Redirect halaman utama ke login
Route::get('/', fn() => redirect()->route('login'));

// ----------------------------------------------------
// 1. ROUTE TAMU (Hanya bisa diakses jika BELUM login)
// ----------------------------------------------------
Route::middleware(IsGuest::class)->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ----------------------------------------------------
// 2. ROUTE TERPROTEKSI (Sudah Login)
// ----------------------------------------------------
Route::middleware(IsLoggedIn::class)->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // HALAMAN UMUM (Siswa & Guru)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD RESEP
    Route::get('/resep', [ResepController::class, 'create'])->name('resep');
    Route::get('/resep/create', [ResepController::class, 'create'])->name('resep.create');
    Route::post('/resep', [ResepController::class, 'store'])->name('resep.store');
    Route::get('/resep/{resep}', [ResepController::class, 'show'])->name('resep.show');
    Route::get('/resep/{resep}/edit', [ResepController::class, 'edit'])->name('resep.edit');
    Route::put('/resep/{resep}', [ResepController::class, 'update'])->name('resep.update');
    Route::delete('/resep/{resep}', [ResepController::class, 'destroy'])->name('resep.destroy');

    Route::get('/master-harga', fn() => view('master-harga'))->name('master-harga');
    Route::get('/panduan-harga', fn() => view('panduan-harga'))->name('panduan-harga');

    // FITUR FAVORIT RESEP (Siswa & Guru)
    Route::post('/resep/{resep}/favorit', [FavoritResepController::class, 'toggle'])->name('favorit.toggle');

    // KHUSUS GURU / ADMIN
    Route::middleware(IsAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/moderasi', fn() => view('admin.moderasi'))->name('moderasi');
        
        // Route untuk Guru memberikan penilaian resep
        Route::post('/resep/{resep}/penilaian', [PenilaianResepController::class, 'store'])->name('penilaian.store');
    });

    // Alias /moderasi agar siswa yang coba akses /moderasi langsung diproses oleh middleware IsAdmin
    Route::middleware(IsAdmin::class)->get('/moderasi', fn() => redirect()->route('admin.moderasi'));

});