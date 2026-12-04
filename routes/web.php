<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;

Route::redirect('/', '/katalog');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
