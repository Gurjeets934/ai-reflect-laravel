<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ReflectionController;


 
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/reflections', [ReflectionController::class, 'store']);
    Route::get('/reflections', [ReflectionController::class, 'index']);
    Route::get('/mood-stats', [ReflectionController::class, 'moodStats']);
    Route::get('/mood-weekly', [ReflectionController::class, 'weeklyMood']);
    Route::get('/reflection-summary', [ReflectionController::class, 'summary']);
    Route::get('/reflection-streak', [ReflectionController::class, 'streak']);
    Route::get('/dashboard', [ReflectionController::class, 'dashboard']);
    Route::put('/reflections/{id}', [ReflectionController::class,'update']);
Route::delete('/reflections/{id}', [ReflectionController::class,'destroy']);
});

Route::middleware('auth:sanctum')->get('/test', function (Request $request) {
    return $request->user();
});