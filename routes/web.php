<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/demo/{slug}', [ProductController::class, 'demo'])->name('products.demo');

Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::delete('/keranjang/{itemKey}', [CartController::class, 'remove'])
    ->where('itemKey', '[A-Za-z0-9\-:]+')
    ->name('cart.remove');

Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout.store');
Route::get('/checkout/sukses/{referenceCode}', [CartController::class, 'success'])->name('checkout.success');

Route::get('/kebijakan-privasi', [PageController::class, 'privacy'])->name('legal.privacy');
Route::get('/syarat-ketentuan', [PageController::class, 'terms'])->name('legal.terms');
Route::get('/informasi-lisensi', [PageController::class, 'license'])->name('legal.license');
