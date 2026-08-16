<?php

use App\Http\Controllers\TodosController;
use App\Http\Controllers\ShareController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('/', TodosController::class,
    ['parameters' => ['' => 'todoId']]);

Route::apiResource('/{todoId}/share', ShareController::class, 
['parameters' => ['share' => 'userId']]);