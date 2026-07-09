<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;

// Route Autentikasi Publik
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Route yang Dilindungi oleh Laravel Sanctum
Route::middleware('auth:sanctum')->group(function () {
    
    // Route Categories & Items (Kecuali fungsi Delete)
    Route::apiResource('categories', CategoryController::class)->except(['destroy']);
    Route::apiResource('items', ItemController::class)->except(['destroy']);
    
    // Khusus Route Delete hanya boleh diakses oleh Admin
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('role:admin');
    Route::delete('items/{item}', [ItemController::class, 'destroy'])->middleware('role:admin');
});