<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use App\Http\Controllers\Owner\PenggunaController;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboard;
use App\Http\Controllers\Penjual\ListingController;
use App\Http\Controllers\Peternak\DashboardController as PeternakDashboard;
use App\Http\Controllers\Peternak\StokIkanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PELANGGAN (customer)
|--------------------------------------------------------------------------
*/
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::post('keranjang/{listing}', [KatalogController::class, 'beli'])->name('katalog.beli');
    // Tahap 3: keranjang, checkout, pesanan saya, lacak, ulasan.
});

/*
|--------------------------------------------------------------------------
| LOGIN / DAFTAR / KELUAR
|--------------------------------------------------------------------------
| Pelanggan dan staf (owner, penjual, peternak) punya halaman login terpisah.
| Semua memakai tabel users, dibedakan oleh kolom "role".
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);

    Route::get('staff/login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('staff/login', [AuthController::class, 'staffLogin']);
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| OWNER
|--------------------------------------------------------------------------
*/
Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/', [OwnerDashboard::class, 'index'])->name('dashboard');
    Route::patch('pengguna/{pengguna}/status', [PenggunaController::class, 'status'])->name('pengguna.status');
    Route::resource('pengguna', PenggunaController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| PETERNAK
|--------------------------------------------------------------------------
*/
Route::prefix('peternak')->name('peternak.')->middleware(['auth', 'role:peternak'])->group(function () {
    Route::get('/', [PeternakDashboard::class, 'index'])->name('dashboard');
    Route::resource('stok', StokIkanController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| PENJUAL
|--------------------------------------------------------------------------
*/
Route::prefix('penjual')->name('penjual.')->middleware(['auth', 'role:penjual'])->group(function () {
    Route::get('/', [PenjualDashboard::class, 'index'])->name('dashboard');
    Route::resource('listing', ListingController::class)->except(['show']);
});
