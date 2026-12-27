<?php

use App\Http\Controllers\MasukController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [MasukController::class, 'tampilkanForm'])->name('login');
    Route::post('/masuk', [MasukController::class, 'proses'])->middleware('throttle:5,1');
});

Route::post('/keluar', [MasukController::class, 'keluar'])->middleware('auth')->name('keluar');
