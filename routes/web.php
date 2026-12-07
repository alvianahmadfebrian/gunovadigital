<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:contact-inquiry')
    ->name('contact.store');

Route::get('/kebijakan-privasi', [PageController::class, 'privacy'])->name('legal.privacy');
Route::get('/syarat-ketentuan', [PageController::class, 'terms'])->name('legal.terms');
Route::get('/informasi-lisensi', [PageController::class, 'license'])->name('legal.license');
