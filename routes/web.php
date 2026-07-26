<?php

use App\Http\Controllers\PublicUmkmController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicUmkmController::class, 'home'])->name('home');

Route::get('/daftar', [PublicUmkmController::class, 'daftar'])->name('umkm.daftar');
Route::get('/umkm/{umkm}', [PublicUmkmController::class, 'detail'])->name('umkm.detail');

Route::get('/pendataan', [PublicUmkmController::class, 'create'])->name('pendataan.create');
Route::post('/pendataan', [PublicUmkmController::class, 'store'])->name('pendataan.store');
Route::get('/pendataan/{umkm}/edit', [PublicUmkmController::class, 'edit'])->name('pendataan.edit');
Route::put('/pendataan/{umkm}', [PublicUmkmController::class, 'update'])->name('pendataan.update');
Route::get('/pendataan/{umkm}/sukses', [PublicUmkmController::class, 'success'])->name('pendataan.success');
