<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\PenilaianResepController;
use App\Http\Controllers\FavoritResepController;
use App\Http\Controllers\MasterHargaController;
use App\Http\Controllers\ModerasiBahanController;
use App\Http\Controllers\PanduanHargaController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Guru\DistributionController;
use App\Http\Controllers\Guru\FinanceController;
use App\Http\Controllers\Guru\FinancialReportController;
use App\Http\Controllers\ProductionController;
use App\Http\Middleware\IsGuest;
use App\Http\Middleware\IsLoggedIn;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsGuru;
use App\Http\Middleware\IsSiswa;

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

    // DASHBOARD UMUM & SPESIFIK ROLE
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::middleware(IsAdmin::class)->get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::middleware(IsGuru::class)->get('/guru/dashboard', [DashboardController::class, 'index'])->name('guru.dashboard');

    // KHUSUS ADMINISTRATOR (Manajemen Pengguna & Konfigurasi Sistem)
    Route::middleware(IsAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });

    // CRUD RESEP
    Route::get('/resep', [ResepController::class, 'create'])->name('resep');
    Route::get('/resep/create', [ResepController::class, 'create'])->name('resep.create');
    Route::post('/resep', [ResepController::class, 'store'])->name('resep.store');
    Route::get('/resep/{resep}', [ResepController::class, 'show'])->name('resep.show');
    Route::get('/resep/{resep}/edit', [ResepController::class, 'edit'])->name('resep.edit');
    Route::put('/resep/{resep}', [ResepController::class, 'update'])->name('resep.update');
    Route::delete('/resep/{resep}', [ResepController::class, 'destroy'])->name('resep.destroy');

    // MASTER HARGA GLOBAL & PANDUAN STANDAR BIAYA
    Route::get('/master-harga', [MasterHargaController::class, 'index'])->name('master-harga');
    Route::post('/master-harga/pengajuan/perubahan-harga/{bahanBaku}', [MasterHargaController::class, 'ajukanPerubahanHarga'])->name('master-harga.ajukan-perubahan');
    Route::post('/master-harga/pengajuan/bahan-baru', [MasterHargaController::class, 'ajukanBahanBaru'])->name('master-harga.ajukan-baru');
    Route::get('/panduan-harga', [PanduanHargaController::class, 'index'])->name('panduan-harga');

    // Pengelolaan langsung Master Harga hanya untuk Guru & Admin
    Route::middleware(IsGuru::class)->group(function () {
        Route::post('/master-harga', [MasterHargaController::class, 'store'])->name('master-harga.store');
        Route::put('/master-harga/{bahanBaku}', [MasterHargaController::class, 'update'])->name('master-harga.update');
    });

    // FITUR FAVORIT RESEP (Siswa, Guru, Admin)
    Route::get('/favorit', [FavoritResepController::class, 'index'])->name('favorit.index');
    Route::post('/resep/{resep}/favorit', [FavoritResepController::class, 'toggle'])->name('favorit.toggle');

    // CATATAN & RIWAYAT PRODUKSI (Khusus Siswa)
    Route::middleware(IsSiswa::class)->prefix('produksi')->name('produksi.')->group(function () {
        Route::get('/', [ProductionController::class, 'index'])->name('index');
        Route::post('/', [ProductionController::class, 'store'])->name('store');
        Route::get('/{production}', [ProductionController::class, 'show'])->name('show');
        Route::put('/{production}', [ProductionController::class, 'update'])->name('update');
        Route::delete('/{production}', [ProductionController::class, 'destroy'])->name('destroy');
    });

    // KHUSUS GURU & ADMINISTRATOR (Moderasi Pengajuan Bahan & Penilaian Resep)
    Route::middleware(IsGuru::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/moderasi', [ModerasiBahanController::class, 'index'])->name('moderasi');
        Route::post('/moderasi/{pengajuan}/approve', [ModerasiBahanController::class, 'approve'])->name('moderasi.approve');
        Route::post('/moderasi/{pengajuan}/reject', [ModerasiBahanController::class, 'reject'])->name('moderasi.reject');
        Route::post('/moderasi/{pengajuan}/clarify', [ModerasiBahanController::class, 'clarify'])->name('moderasi.clarify');
        Route::post('/moderasi/bulk-approve', [ModerasiBahanController::class, 'bulkApprove'])->name('moderasi.bulk-approve');
        
        // Penilaian Resep oleh Guru / Admin
        Route::post('/resep/{resep}/penilaian', [PenilaianResepController::class, 'store'])->name('penilaian.store');
    });

    // RIWAYAT PRODUKSI SISWA, DISTRIBUSI, KEUANGAN & LAPORAN — KHUSUS GURU & ADMIN
    Route::middleware(IsGuru::class)->prefix('guru')->name('guru.')->group(function () {
        // Riwayat Produksi Siswa
        Route::get('/produksi-siswa', [ProductionController::class, 'guruIndex'])->name('produksi.index');
        Route::get('/produksi-siswa/{production}', [ProductionController::class, 'guruShow'])->name('produksi.show');

        // Distribusi & Penjualan Produk
        Route::get('/distribusi', [DistributionController::class, 'index'])->name('distribusi.index');
        Route::post('/distribusi', [DistributionController::class, 'store'])->name('distribusi.store');
        Route::delete('/distribusi/{distribution}', [DistributionController::class, 'destroy'])->name('distribusi.destroy');
        Route::post('/distribusi/{distribution}/penjualan', [DistributionController::class, 'storeSale'])->name('distribusi.sale.store');
        Route::delete('/distribusi/penjualan/{sale}', [DistributionController::class, 'destroySale'])->name('distribusi.sale.destroy');

        // Manajemen Tujuan Distribusi
        Route::post('/distribusi/tujuan', [DistributionController::class, 'storeDestination'])->name('distribusi.destination.store');
        Route::post('/distribusi/tujuan/{destination}/toggle', [DistributionController::class, 'toggleDestination'])->name('distribusi.destination.toggle');
        Route::delete('/distribusi/tujuan/{destination}', [DistributionController::class, 'destroyDestination'])->name('distribusi.destination.destroy');

        // Manajemen Pemasukan & Pengeluaran
        Route::get('/keuangan', [FinanceController::class, 'index'])->name('keuangan.index');
        Route::post('/keuangan/pemasukan', [FinanceController::class, 'storeIncome'])->name('keuangan.income.store');
        Route::delete('/keuangan/pemasukan/{income}', [FinanceController::class, 'destroyIncome'])->name('keuangan.income.destroy');
        Route::post('/keuangan/pengeluaran', [FinanceController::class, 'storeExpense'])->name('keuangan.expense.store');
        Route::delete('/keuangan/pengeluaran/{expense}', [FinanceController::class, 'destroyExpense'])->name('keuangan.expense.destroy');

        // Laporan Keuangan & Export (Excel & PDF)
        Route::get('/laporan-keuangan', [FinancialReportController::class, 'index'])->name('laporan.index');
        Route::get('/laporan-keuangan/export', [FinancialReportController::class, 'export'])->name('laporan.export');
        Route::get('/laporan-keuangan/export-pdf', [FinancialReportController::class, 'exportPdf'])->name('laporan.export.pdf');
    });

    // Alias /moderasi untuk kemudahan navigasi
    Route::middleware(IsGuru::class)->get('/moderasi', fn() => redirect()->route('admin.moderasi'));

});
