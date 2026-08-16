<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Models\User;

// Bind the route parameter "userId" to the User model so route-model binding works
Route::model('userId', User::class);

Route::middleware('auth:sanctum')->group(function () {
    // Users collection
    Route::get('/', [UsersController::class, 'index']);
    Route::post('/', [UsersController::class, 'store']);

    // Single user operations (userId bound to User model)
    Route::get('/{userId}', [UsersController::class, 'show']);
    Route::patch('/{userId}', [UsersController::class, 'update']);
    Route::delete('/{userId}', [UsersController::class, 'destroy']);

    // User-specific todo endpoints
    Route::get('/{userId}/todos', [\App\Http\Controllers\TodosController::class, 'index']);
    Route::post('/{userId}/todos', [\App\Http\Controllers\TodosController::class, 'store']);
    Route::get('/{userId}/todos/{todoId}', [\App\Http\Controllers\TodosController::class, 'show']);
    Route::put('/{userId}/todos/{todoId}', [\App\Http\Controllers\TodosController::class, 'update']);
    Route::delete('/{userId}/todos/{todoId}', [\App\Http\Controllers\TodosController::class, 'destroy']);

    // Owned/shared todo listings
    Route::get('/{userId}/owned-todos', [\App\Http\Controllers\TodosController::class, 'owned']);
    Route::get('/{userId}/shared-todos', [\App\Http\Controllers\TodosController::class, 'shared']);
});