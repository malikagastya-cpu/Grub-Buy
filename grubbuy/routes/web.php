<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// TAHAP 2A & 2B — MALIK (Beranda, Katalog, Auth & Profil Pembeli)
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'catalog'])->name('catalog');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::get('/akun/profil', [Buyer\ProfileController::class, 'edit'])->name('buyer.profile.edit');
    Route::put('/akun/profil', [Buyer\ProfileController::class, 'update'])->name('buyer.profile.update');

    // Placeholder sementara untuk link di navbar & kartu produk (diganti saat Tahap 2E & 3B)
    Route::get('/pesanan-saya', fn () => redirect()->route('home')->with('info', 'Menu Pesanan Saya akan aktif di Tahap 3B.'))
        ->name('buyer.orders.index');
    Route::get('/pesanan-saya/{order}', fn () => redirect()->route('home')->with('info', 'Detail Pesanan akan aktif di Tahap 3B.'))
        ->name('buyer.orders.show');
    Route::get('/admin/dashboard', fn () => redirect()->route('home')->with('info', 'Panel Admin akan dikerjakan Yusuf di Tahap 2E.'))
        ->name('admin.dashboard');
});

// Placeholder sementara untuk klik kartu produk (diganti saat Tahap 3A & 2D)
Route::get('/grup-beli/{buyGroup}', fn () => redirect()->route('catalog')->with('info', 'Halaman detail produk & beli akan aktif di Tahap 3A.'))
    ->name('groups.show');
Route::get('/media/publik/{path}', fn () => abort(404))
    ->where('path', '.*')
    ->name('media.public');