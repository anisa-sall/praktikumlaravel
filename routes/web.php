<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        return "Admin Users";
    });
    Route::get('/settings', function () {
        return "Admin Settings";
    });
});


Route::get('/tampil/{id}', function ($id) {
    return "Mahasiswa ID: " . $id;
});

Route::get('/muncul/{name?}', function ($name = null) {
    return $name ? "User: " . $name : "User tidak ditemukan";
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// routes/web.php
Route::get('/beranda', function () {
    return view('home');
});