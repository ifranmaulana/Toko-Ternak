<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PakanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (Must be logged in)
Route::middleware(['check.login'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Only Routes (Master Data CRUD)
    Route::middleware(['check.admin'])->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('pakan', PakanController::class);
        Route::resource('pelanggan', PelangganController::class);
    });

    // Sales Transactions (Admin & Kasir)
    Route::resource('transaksi', TransaksiController::class);

    // Reports (Admin & Kasir)
    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
    Route::get('/laporan/audit', [LaporanController::class, 'auditLog'])->name('laporan.audit');
});
