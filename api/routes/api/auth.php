<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/**
 * Login
 */
Route::post('/login', [AuthController::class, 'login']);


/**
 * Register new user
 */
Route::post('/register',[AuthController::class, 'register']);

/**
 * Refresh access tokens
 */

Route::post('/refresh',[AuthController::class, 'refresh']);


Route::middleware('auth:sanctum')->group(function(){


    /**
     * Logout
     */
    Route::post('/logout',[AuthController::class, 'logout']);

    /**
     * Check my details
     */

    Route::post('/me',[AuthController::class, 'me']);
});