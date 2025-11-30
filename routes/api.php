<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All API routes go here. JWT authentication is used.
|
*/

// ---- PUBLIC ROUTES ----
Route::post('/login', [AuthController::class, 'login']);

// ---- PROTECTED ROUTES (JWT using 'auth:api' middleware) ----
Route::middleware(['auth:api'])->group(function () {

    // Get authenticated user
    Route::get('/user', [AuthController::class, 'me']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Refresh token
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // Task 2 — Add product to cart
    Route::post('/cart/add', [CartController::class, 'addProduct']);
});
