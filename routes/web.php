<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

// === ROUTE PUBLIK (Bisa diakses siapa saja) ===
Route::get('/', function () {
    return view('welcome'); // Atau redirect('/login');
});

// Route Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Route Register (Daftar)
Route::get('/register', [AuthController::class, 'showRegisterForm']);
Route::post('/register', [AuthController::class, 'register']);


// === ROUTE PRIVATE (Harus Login dulu) ===
// Kita bungkus route produk dengan middleware 'auth'
Route::middleware('auth')->group(function () {
    
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}/edit', [ProductController::class, 'edit']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    Route::get('/foods', [App\Http\Controllers\FoodController::class, 'index']);
    Route::get('/foods/create', [App\Http\Controllers\FoodController::class, 'create']);
    Route::post('/foods', [App\Http\Controllers\FoodController::class, 'store']);
    Route::get('/foods/{id}/edit', [App\Http\Controllers\FoodController::class, 'edit']);
    Route::put('/foods/{id}', [App\Http\Controllers\FoodController::class, 'update']);
    Route::delete('/foods/{id}', [App\Http\Controllers\FoodController::class, 'destroy']);

});