<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/menu', [MenuController::class, 'index']);

Route::get('/tambah-menu', function () {
    return view('tambah-menu');
});

Route::post('/proses-tambah', [MenuController::class, 'store']);

Route::get('/edit-menu/{id}', [MenuController::class, 'edit'])->name('menu.edit');

Route::put('/proses-edit/{id}', [MenuController::class, 'update'])->name('menu.update');

Route::delete('/hapus-menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');