<?php

use Illuminate\Support\Facades\Route;

// 1. Route /api/status
Route::get('/status', function () {
    return response()->json([
        'app' => 'Todo API',
        'status' => 'running'
    ]);
});

// 2. Route /api/greet/{name}
Route::get('/greet/{name}', function ($name) {
    return response()->json([
        'message' => "Hello, $name!"
    ]);
});