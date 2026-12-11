<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/clientes/papelera', [ClienteController::class, 'papelera']);
    Route::post('/clientes/{id}/restaurar', [ClienteController::class, 'restaurar'])->whereNumber('id');
    Route::apiResource('clientes', ClienteController::class)->whereNumber('cliente');
});
