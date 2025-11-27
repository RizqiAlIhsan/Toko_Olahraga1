<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PromoCodeController;
use App\Http\Controllers\MediaController;

Route::get('/', function () {
    return view('home.user.dashboard');
});

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Barang
Route::delete('/barangs/bulk-destroy', [BarangController::class, 'bulkDestroy'])->name('barangs.bulk-destroy');
Route::resource('barangs', BarangController::class);

Route::get('media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

// Halaman Pelanggan - Profil dan Produk Favorit
Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
Route::post('/pelanggan/favorit/{barangId}', [PelangganController::class, 'tambahFavorit'])->name('pelanggan.tambahFavorit');
Route::delete('/pelanggan/favorit/{barangId}', [PelangganController::class, 'hapusFavorit'])->name('pelanggan.hapusFavorit');

// Halaman Penjualan
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::post('/penjualan/cart/{id}', [PenjualanController::class, 'addToCart'])->name('penjualan.addToCart');
Route::get('/penjualan/cart', [PenjualanController::class, 'cart'])->name('penjualan.cart');
Route::post('/penjualan/cart/{id}/update', [PenjualanController::class, 'updateCart'])->name('penjualan.updateCart');
Route::delete('/penjualan/cart/{id}', [PenjualanController::class, 'removeFromCart'])->name('penjualan.removeFromCart');
Route::post('/penjualan/cart/clear', [PenjualanController::class, 'clearCart'])->name('penjualan.clearCart');
Route::post('/penjualan/checkout', [PenjualanController::class, 'checkout'])->name('penjualan.checkout');
Route::get('/penjualan/struk/{id}', [PenjualanController::class, 'struk'])->name('penjualan.struk');

// Kode Promo
Route::get('/promo/create', [PromoCodeController::class, 'create'])->name('promo.create');
Route::post('/promo', [PromoCodeController::class, 'store'])->name('promo.store');
Route::delete('/promo/{promo}', [PromoCodeController::class, 'destroy'])->name('promo.destroy');
