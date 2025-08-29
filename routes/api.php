<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\API\AuthController;

// ========================
// AUTHENTIKASI PUBLIC ROUTES
// ========================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ========================
// AUTHENTIKASI PROTECTED ROUTES (Sanctum)
// ========================
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'me'])->middleware('auth:sanctum');

// ========================
// ENDPOINT UNTUK ADMIN & USER (READ ONLY)
// ========================
Route::middleware(['auth:sanctum', 'role:admin|user'])->group(function () {
    // Bisa diakses admin & user
    Route::get('/products', [ProductController::class, 'index']);
});

// ========================
// ENDPOINT KHUSUS ADMIN (CRUD PRODUK)
// ========================
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}', [ProductController::class, 'show']); 
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});

