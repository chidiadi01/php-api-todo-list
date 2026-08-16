<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::prefix('v1')->group(function () {


    Route::get('/test', function () {
        return response()->json(['message' => 'Test route works!']);
    });

   Route::prefix('todos')->scopeBindings()->group(function(){
    require base_path('routes/api/todos.php');
   });

   Route::prefix('auth')->group(function() {
    require base_path('routes/api/auth.php');
   });

   Route::prefix('notifications')->group(function(){
    require base_path('routes/api/notifications.php');
   });

   //I should do users next.
    Route::prefix('users')->group(function(){
     // users routes are protected by sanctum at the inclusion site
     require base_path('routes/api/users.php');
    });

});

