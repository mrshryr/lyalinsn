<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->get('/messages/{friendId}', [MessageController::class, 'getMessages']);

Route::middleware('auth')->get('/messages/{friendId}', [MessageController::class, 'getMessages']);
