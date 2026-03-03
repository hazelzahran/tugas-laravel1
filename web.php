<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Route Hello
Route::get('/hello', function () {
    return "Hello Laravel!";
});

// Route About dengan Nama dan NIM asli kamu
Route::get('/about', function () {
    return "Nama: Muhammad Hazel Zahran Saleh - NIM: 245150707111004";
});

// Route Home
Route::get('/home', [HomeController::class, 'index']);