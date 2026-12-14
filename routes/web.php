<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\IkanController;
use App\Http\Controllers\Admin\PesananController as AdminPesanan;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use App\Http\Controllers\Owner\LaporanController;
use App\Http\Controllers\Owner\PenggunaController;
use App\Http\Controllers\Owner\PesananController as OwnerPesanan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PELANGGAN (customer)
|--------------------------------------------------------------------------
*/
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::post('keranjang/{ikan}', [KatalogController::class, 'beli'])->name('katalog.beli');
    // Tahap 3: keranjang, checkout, pesanan saya, ulasan.
    Route::get('keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::patch('keranjang/{ikan}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('keranjang/{ikan}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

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
| Satu halaman login untuk semua peran. Peran (owner, admin, customer)
| dibaca dari kolom "role" akun, lalu pengguna diarahkan ke halamannya masing-masing.
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// Alamat lama login staf dialihkan ke login bersama.
Route::redirect('staff/login', '/login');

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
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/ekspor', [LaporanController::class, 'ekspor'])->name('laporan.ekspor');
    Route::get('pesanan', [OwnerPesanan::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [OwnerPesanan::class, 'show'])->name('pesanan.show');
    Route::patch('pesanan/{pesanan}/klaim', [OwnerPesanan::class, 'klaim'])->name('pesanan.klaim');
});

/*
|--------------------------------------------------------------------------
| ADMIN (penjualan, stok, dan data ikan)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::patch('ikan/{ikan}/stok', [IkanController::class, 'stok'])->name('ikan.stok');
    Route::resource('ikan', IkanController::class)->except(['show']);

    Route::get('pesanan', [AdminPesanan::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [AdminPesanan::class, 'show'])->name('pesanan.show');
    Route::patch('pesanan/{pesanan}', [AdminPesanan::class, 'update'])->name('pesanan.update');
});
