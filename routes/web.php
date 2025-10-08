<?php

use App\Http\Controllers\EkstrakulikulerController;
use App\Http\Controllers\GaleriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/ekstrakulikuler', function () {
    return view('ekstrakulikuler');
});
Route::get('/galeri', function () {
    return view('galeri');
});

Route::get('ekstrakulikuler', [EkstrakulikulerController::class, 'index'])->name('ekstrakulikuler');
Route::get('galeri', [GaleriController::class, 'index'])->name('galeri');

