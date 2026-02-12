<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dosen', function () {
    return view('dosen.index');
});
// DOSEN
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::get('/dosen/create', [DosenController::class, 'create'])->name('dosen.create');
Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
