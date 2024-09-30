<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;
use Kreait\Firebase\Database;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->get('/messages/{friendId}', [MessageController::class, 'getMessages']);

Route::middleware('auth')->get('/messages/{friendId}', [MessageController::class, 'getMessages']);


Route::post('/messages', function (Request $request, Database $database) {
    $message = $request->input('message');
    $userId = $request->input('user_id');
    $timestamp = now()->timestamp;

    // Save the message to the Realtime Database
    $database->getReference("messages/{$timestamp}")
        ->set([
            'user_id' => $userId,
            'message' => $message,
            'timestamp' => $timestamp,
        ]);

    return response()->json(['status' => 'Message saved successfully']);
});