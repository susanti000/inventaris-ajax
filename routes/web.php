<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;

// 1. Rute Utama langsung menampilkan halaman login (Tanpa middleware guest yang ribet)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. KELOMPOK ROUTE ADMIN (Hanya bisa diakses setelah login & memiliki role admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [BarangController::class, 'indexAdmin'])->name('admin.dashboard');
    Route::get('/barang/data', [BarangController::class, 'fetchData'])->name('barang.data');
    Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit']);
    Route::post('/barang/{id}/update', [BarangController::class, 'update']);
    Route::delete('/barang/{id}/delete', [BarangController::class, 'destroy']);
});

// 3. KELOMPOK ROUTE USER / PELANGGAN (Hanya bisa diakses setelah login & memiliki role user)
Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [BarangController::class, 'indexUser'])->name('user.dashboard');
    Route::get('/barang/data-user', [BarangController::class, 'fetchData'])->name('barang.data.user');
    Route::get('/riwayat-sewa', [BarangController::class, 'fetchSewaHistory'])->name('user.riwayat.sewa');
    Route::post('/barang/{id}/sewa', [BarangController::class, 'sewaBarang'])->name('barang.sewa');
});