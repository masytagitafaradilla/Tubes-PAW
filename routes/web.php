<?php

use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');

Route::get('/buku/{buku}', [KatalogController::class, 'show'])->name('katalog.show');

