<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AuthController;

// Route untuk cek data pelanggan berdasarkan nomor WA
Route::get('/cek-pelanggan', [InventoryController::class, 'cekPelanggan']);

// Route Publik (Bisa diakses siapapun tanpa login)
Route::get('/', [InventoryController::class, 'index']);
Route::get('/keluar', [InventoryController::class, 'keluar']);
Route::post('/keluar', [InventoryController::class, 'storeKeluar']);
Route::get('/nota/{id}', [InventoryController::class, 'nota']);

// Hapus barang: verifikasi login admin langsung saat proses hapus dijalankan
Route::delete('/barang/{id}', [InventoryController::class, 'hapusBarang']);

// Route Terkunci (Khusus Admin - Wajib Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/masuk', [InventoryController::class, 'masuk']);
    Route::post('/masuk', [InventoryController::class, 'storeMasuk']);

    Route::get('/barang/{id}/edit', [InventoryController::class, 'editBarang']);
    Route::put('/barang/{id}', [InventoryController::class, 'updateBarang']);
});

// Route Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/buat-admin', function () {
    \App\Models\User::firstOrCreate(
        ['email' => 'admin@azlan.com'],
        [
            'name'     => 'Admin Azlan',
            'password' => \Illuminate\Support\Facades\Hash::make('azlan123'),
        ]
    );
    return 'Akun Admin Berhasil Dibuat!';
});