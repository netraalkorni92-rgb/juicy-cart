<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\HistoryController;

Route::redirect('/', '/katalog');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');

Route::get('/akun', [AccountController::class, 'show'])->name('akun');
Route::put('/akun', [AccountController::class, 'update'])->name('akun.update');
Route::put('/akun/password', [AccountController::class, 'password'])->name('akun.password');

Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang');
Route::post('/keranjang', [CartController::class, 'store'])->name('keranjang.store');
Route::patch('/keranjang/{key}', [CartController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/{key}', [CartController::class, 'destroy'])->name('keranjang.destroy');

Route::get('/lacak', [TrackingController::class, 'index'])->name('lacak');

Route::get('/riwayat', [HistoryController::class, 'index'])->name('riwayat');