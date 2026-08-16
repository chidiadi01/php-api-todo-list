<?php

use App\Http\Controllers\NotificationsController;
use Illuminate\Support\Facades\Route;


/**
 * Get all notifications
 */
Route::get('/', [NotificationsController::class, 'index']);

/**
 * Get a particular notification
 */

Route::get('/{notificationId}',[NotificationsController::class,'show']);

/**
 * Mark the articular notification as read
 */

Route::patch('/{notificationId}/read',[NotificationsController::class,'patch']);

/**
 * Mark all the notifications as read
 */


Route::patch('/read-all', [NotificationsController::class, 'patch']);