<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use App\Http\Controllers\Owner\PenggunaController;
use App\Http\Controllers\Owner\PesananController as OwnerPesanan;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboard;
use App\Http\Controllers\Penjual\ListingController;
use App\Http\Controllers\Penjual\PesananController as PenjualPesanan;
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
    // Tahap 3: keranjang, checkout, pesanan saya, ulasan.
    Route::get('keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::patch('keranjang/{listing}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('keranjang/{listing}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::get('checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
    Route::post('pesanan/{pesanan}/terima', [PesananController::class, 'terima'])->name('pesanan.terima');
    Route::post('pesanan/{pesanan}/klaim', [PesananController::class, 'klaim'])->name('pesanan.klaim');
    Route::post('pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');
    Route::post('pesanan/{pesanan}/ulasan', [UlasanController::class, 'store'])->name('pesanan.ulasan');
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
    Route::get('pesanan', [OwnerPesanan::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [OwnerPesanan::class, 'show'])->name('pesanan.show');
    Route::patch('pesanan/{pesanan}/klaim', [OwnerPesanan::class, 'klaim'])->name('pesanan.klaim');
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
    Route::get('pesanan', [PenjualPesanan::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [PenjualPesanan::class, 'show'])->name('pesanan.show');
    Route::patch('pesanan/{pesanan}', [PenjualPesanan::class, 'update'])->name('pesanan.update');
});
