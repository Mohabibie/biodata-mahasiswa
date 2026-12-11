<?php

use App\Http\Controllers\MahasiswaController;
use App\Models\Mahasiswa;

Route::get('/', function () {
    return view('dashboard', ['total' => Mahasiswa::count()]);
})->name('dashboard');

Route::resource('mahasiswa', MahasiswaController::class);