<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;

Route::post('/register', [AuthController::class,'register']);
Route::get('/register', function () {
    return response()->json(['message' => 'Please use POST to register.'], 405);
});

Route::post('/login', [AuthController::class,'login']);
Route::get('/login', function () {
    return response()->json(['message' => 'Please use POST to login.'], 405);
});

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class,'logout']);

