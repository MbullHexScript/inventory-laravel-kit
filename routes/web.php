<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AkunKasirController;

/*
|--------------------------------------------------------------------------
| Route Autentikasi (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

/*
|--------------------------------------------------------------------------
| Route Aplikasi (Auth Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Redirect root ke dashboard
    Route::get('/', fn() => redirect()->route('dashboard'));

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Halaman Kasir (POS)
    Route::prefix('kasir')->name('kasir.')->middleware('role:admin,kasir')->group(function () {
        Route::get('/', [KasirController::class, 'index'])->name('index');
        Route::post('/proses', [KasirController::class, 'proses'])->name('proses');
        Route::get('/struk/{transaksi}', [KasirController::class, 'struk'])->name('struk');
    });

    // Manajemen Produk
    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('produk', ProdukController::class)
            ->parameters(['produk' => 'produk'])
            ->only(['index', 'show', 'create', 'store']);
    });
    Route::middleware('role:admin')->group(function () {
        Route::resource('produk', ProdukController::class)
            ->parameters(['produk' => 'produk'])
            ->only(['edit', 'update', 'destroy']);
    });

    // Manajemen Kategori (CRUD)
    Route::middleware('role:admin')->group(function () {
        Route::resource('kategori', KategoriController::class)->except(['show']);
    });

    // Riwayat Transaksi
    Route::prefix('transaksi')->name('transaksi.')->middleware('role:admin,kasir')->group(function () {
        Route::get('/', [TransaksiController::class, 'index'])->name('index');
        Route::get('/{transaksi}', [TransaksiController::class, 'show'])->name('show');
    });
    Route::prefix('transaksi')->name('transaksi.')->middleware('role:admin')->group(function () {
        Route::patch('/{transaksi}/batalkan', [TransaksiController::class, 'batalkan'])->name('batalkan');
    });

    // Admin: Manajemen Akun Kasir
    Route::middleware('role:admin')->group(function () {
        Route::resource('akun-kasir', AkunKasirController::class)
            ->parameters(['akun-kasir' => 'user'])
            ->except(['show']);
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
