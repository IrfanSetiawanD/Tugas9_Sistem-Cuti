<?php

use App\Http\Controllers\CutiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CutiController::class, 'index'])->name('cuti.index');
Route::post('/cuti/store', [CutiController::class, 'store'])->name('cuti.store');
Route::get('/cuti/konfirmasi', [CutiController::class, 'konfirmasi'])->name('cuti.konfirmasi');
