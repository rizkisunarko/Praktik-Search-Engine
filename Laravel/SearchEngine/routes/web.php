<?php

use Illuminate\Support\Facades\Route;
// Pastikan baris ini ada agar Laravel tahu lokasi SearchController kamu
use App\Http\Controllers\SearchController; 

// Rute untuk halaman utama
Route::get('/', function () {
    return view('landing');
});

// Rute pencarian dengan gaya Laravel 12
Route::get('/search', [SearchController::class, 'search'])->name('search');