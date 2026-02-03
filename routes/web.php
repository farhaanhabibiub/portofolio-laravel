<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CartPageController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Catatan:
| - Route varian WARNA (areumda-white, bianca-grey, dst) dipasang SEBELUM
|   route wildcard /{product}-{variant} (kalau kamu nanti menambahkannya),
|   supaya tidak ketabrak.
| - Pastikan file view-nya ada di: resources/views/product/<name>.blade.php
|   contoh: product/areumda-white.blade.php => view('product.areumda-white')
*/

// ==========================
// HOMEPAGE
// ==========================
Route::get('/', [HomeController::class, 'index'])->name('home');


// ==========================
// PRODUK (public) - base pages
// ==========================
Route::view('/areumda', 'product.areumda')->name('product.areumda');
Route::view('/bianca', 'product.bianca')->name('product.bianca');
Route::view('/chaine', 'product.chaine')->name('product.chaine');
Route::view('/daendra', 'product.daendra')->name('product.daendra');


// ==========================
// AREUMDA VARIANTS (public) - pages per warna
// ==========================
$AREUMDA_VARIANTS = [
    'white',
    'grey',
    'brown',
    'yellow',
    'matcha',
    'red',
    'pink',
    'skyblue',
    'purple',
    'violet',
];

foreach ($AREUMDA_VARIANTS as $v) {
    Route::view("/areumda-{$v}", "product.areumda-{$v}")
        ->name("product.areumda.{$v}");
}


// ==========================
// BIANCA VARIANTS (public) - pages per warna
// ==========================
$BIANCA_VARIANTS = [
    'white',
    'grey',
    'black',
    'brown',
    'army',
    'denim',
    'yellow',
    'matcha',
    'red',
    'navy',
    'olive',
    'pink',
    'purple',
    'skyblue',
    'violet',
];

foreach ($BIANCA_VARIANTS as $v) {
    Route::view("/bianca-{$v}", "product.bianca-{$v}")
        ->name("product.bianca.{$v}");
}


// ==========================
// AUTH (public)
// ==========================
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', fn() => view('register'))->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/forgot-password', fn() => 'TODO')->name('password.request');


// ==========================
// CART PAGE (public)
// - guest bisa lihat cart localStorage
// - login bisa lihat DB (via controller)
// ==========================
Route::get('/cart', [CartPageController::class, 'index'])->name('cart');


// ==========================
// AUTH-ONLY (login wajib)
// ==========================
Route::middleware('auth')->group(function () {

    // ACCOUNT PAGE
    Route::get('/after-login', fn() => view('after-login'))->name('account');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Wishlist (DB)
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist/status', [WishlistController::class, 'status'])->name('wishlist.status');

    // Cart API (DB)
    Route::get('/cart/summary', [CartController::class, 'summary'])->name('cart.summary');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

    // Cart remove (DB)
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    // Akun page
    Route::get('/akun', fn() => view('akun'))->name('akun');
});
