<?php

use App\Http\Controllers\Api\Auth\AdminAuthController;
use App\Http\Controllers\Api\Auth\UserAuthController;
use App\Http\Controllers\Api\Frontend\HomeController;
use App\Http\Controllers\Api\Frontend\BiodataController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/



// User API Authentication Routes
Route::prefix('user')->group(function () {
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::post('/login', [UserAuthController::class, 'login']);
    
    Route::middleware('auth:api')->group(function () {
        Route::get('/profile', [UserAuthController::class, 'profile']);
        
        Route::post('/logout', [UserAuthController::class, 'logout']);
    });
});

// Admin API Authentication Routes
Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);
    
    Route::middleware('auth:admin-api')->group(function () {
        Route::get('/profile', [AdminAuthController::class, 'profile']);
        Route::post('/logout', [AdminAuthController::class, 'logout']);
    });
});

// -------------------- PUBLIC Homepage API --------------------
Route::get('/slides', [HomeController::class,'slider']);
Route::get('/featured-biodatas', [HomeController::class,'featured']);
Route::get('/stats', [HomeController::class,'stats']);


// -------------------- PUBLIC Biodata API --------------------
Route::get('/biodatas', [BiodataController::class, 'index']);
Route::get('/biodatas/{id}', [BiodataController::class, 'show']);


