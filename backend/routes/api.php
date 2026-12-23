<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\MeController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    /** GET */
    Route::get('/me', MeController::class)->name('api.me');

    /** POST */
    Route::post('/logout', [AuthController::class, 'logout']);
});
