<?php

use App\Http\Controllers\NovelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NovelController::class, 'index'])->name('beranda');
Route::get('/tambah', [NovelController::class, 'create'])->name('tambah');
Route::post('/store', [NovelController::class, 'store'])->name('store');
Route::get('/edit/{novel}', [NovelController::class, 'edit'])->name('edit');
Route::put('/update/{novel}', [NovelController::class, 'update'])->name('update');
Route::delete('/delete/{novel}', [NovelController::class, 'destroy'])->name('delete');

Route::view('/tentang', 'tentang')->name('tentang');
