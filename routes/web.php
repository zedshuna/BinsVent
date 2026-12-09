<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung menampilkan Katalog BinsVent
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

// Route belanja: Wajib Login & Verifikasi Email
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('/transactions', [CartController::class, 'myTransactions'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [CartController::class, 'showTransaction'])->name('transactions.show');
    Route::post('/transactions/{transaction}/check-status', [CartController::class, 'checkStatus'])->name('transactions.check-status');
});

// Redirect /dashboard bawaan Breeze langsung ke Katalog
Route::get('/dashboard', fn () => redirect()->route('catalog.index'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Webhook otomatis dari Midtrans (aktif saat sudah di-hosting online)
Route::post('/midtrans/webhook', [CartController::class, 'webhook'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('midtrans.webhook');

require __DIR__.'/auth.php';