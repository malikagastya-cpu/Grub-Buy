<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

// Penyajian Media Foto Produk Publik
Route::get('/media/publik/{path}', [MediaController::class, 'publicFile'])
    ->where('path', '.*')
    ->name('media.public');

// =========================================================================
// MALIK: Publik, Autentikasi, & Pembeli (Beranda, Katalog, Pesanan, Bukti)
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'catalog'])->name('catalog');
Route::get('/grup-beli/{buyGroup}', [CatalogController::class, 'showGroup'])->name('groups.show');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Bukti Pembayaran Privat (hanya pemilik pesanan & admin)
    Route::get('/media/bukti-pembayaran/{payment}', [MediaController::class, 'paymentProof'])
        ->name('media.payment-proof');

    // Profil & Pesanan Pembeli
    Route::get('/akun/profil', [Buyer\ProfileController::class, 'edit'])->name('buyer.profile.edit');
    Route::put('/akun/profil', [Buyer\ProfileController::class, 'update'])->name('buyer.profile.update');

    Route::post('/grup-beli/{buyGroup}/gabung', [Buyer\OrderController::class, 'joinOrUpdate'])->name('buyer.groups.join');
    Route::get('/pesanan-saya', [Buyer\OrderController::class, 'index'])->name('buyer.orders.index');
    Route::get('/pesanan-saya/{order}', [Buyer\OrderController::class, 'show'])->name('buyer.orders.show');
    Route::post('/pesanan-saya/{order}/batalkan', [Buyer\OrderController::class, 'cancel'])->name('buyer.orders.cancel');
    Route::get('/pesanan-saya/{order}/pembayaran', [Buyer\OrderController::class, 'paymentForm'])->name('buyer.orders.payment');
    Route::post('/pesanan-saya/{order}/pembayaran', [Buyer\OrderController::class, 'submitPayment'])->name('buyer.orders.payment.submit');
    Route::post('/pesanan-saya/{order}/diterima', [Buyer\OrderController::class, 'confirmReceived'])->name('buyer.orders.complete');

    // =====================================================================
    // PANEL ADMIN (2 Peran Saja: Pembeli & Admin Pengelola Toko)
    // =====================================================================
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // --- YUSUF: Dashboard, Sinkronisasi Grup, Verifikasi Bayar, User & Laporan ---
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::post('/grup-beli/sinkronkan', [Admin\DashboardController::class, 'syncGroups'])->name('groups.sync');

        Route::get('/verifikasi-pembayaran', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur verifikasi pembayaran belum dibuat.'))
            ->name('payments.index');
        Route::get('/verifikasi-pembayaran/{payment}', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur verifikasi pembayaran belum dibuat.'))
            ->name('payments.show');
        Route::post('/verifikasi-pembayaran/{payment}/setujui', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur verifikasi pembayaran belum dibuat.'))
            ->name('payments.approve');
        Route::post('/verifikasi-pembayaran/{payment}/tolak', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur verifikasi pembayaran belum dibuat.'))
            ->name('payments.reject');

        Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/{user}', [Admin\UserController::class, 'show'])->name('users.show');
        Route::put('/pengguna/{user}', [Admin\UserController::class, 'updateProfile'])->name('users.update');
        Route::patch('/pengguna/{user}/status', [Admin\UserController::class, 'updateStatus'])->name('users.status');

        Route::get('/laporan', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur laporan penjualan belum dibuat.'))
            ->name('reports.index');

        // --- RAISWA: Kategori, Produk & Stok, Grup Beli & Pengiriman Pesanan ---
        Route::get('/kategori', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/produk', [Admin\ProductController::class, 'index'])->name('products.index');
        Route::get('/produk/tambah', [Admin\ProductController::class, 'create'])->name('products.create');
        Route::post('/produk', [Admin\ProductController::class, 'store'])->name('products.store');
        Route::get('/produk/{product}/ubah', [Admin\ProductController::class, 'edit'])->name('products.edit');
        Route::put('/produk/{product}', [Admin\ProductController::class, 'update'])->name('products.update');
        Route::patch('/produk/{product}/arsip', [Admin\ProductController::class, 'archive'])->name('products.archive');
        Route::delete('/produk/{product}', [Admin\ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/grup-beli', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola grup beli admin belum dibuat.'))
            ->name('groups.index');
        Route::get('/grup-beli/buat', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola grup beli admin belum dibuat.'))
            ->name('groups.create');
        Route::post('/grup-beli', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola grup beli admin belum dibuat.'))
            ->name('groups.store');
        Route::get('/grup-beli/{buyGroup}', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola grup beli admin belum dibuat.'))
            ->name('groups.show');
        Route::get('/grup-beli/{buyGroup}/ubah', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola grup beli admin belum dibuat.'))
            ->name('groups.edit');
        Route::put('/grup-beli/{buyGroup}', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola grup beli admin belum dibuat.'))
            ->name('groups.update');

        Route::get('/pesanan', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola pesanan & pengiriman admin belum dibuat.'))
            ->name('orders.index');
        Route::get('/pesanan/{order}', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola pesanan & pengiriman admin belum dibuat.'))
            ->name('orders.show');
        Route::post('/pesanan/{order}/proses', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola pesanan & pengiriman admin belum dibuat.'))
            ->name('orders.process');
        Route::post('/pesanan/{order}/kirim', fn () => redirect()->route('admin.dashboard')->with('info', 'Fitur kelola pesanan & pengiriman admin belum dibuat.'))
            ->name('orders.ship');
    });
});
