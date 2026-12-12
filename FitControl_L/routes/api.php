<?php

use App\Http\Controllers\Api\AsistenciaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\MembresiaController;
use App\Http\Controllers\Api\PagoController;
use App\Http\Controllers\Api\EjercicioController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::middleware('rol:admin')->group(function (): void {
    Route::get('/clientes/papelera', [ClienteController::class, 'papelera']);
    Route::post('/clientes/{id}/restaurar', [ClienteController::class, 'restaurar'])->whereNumber('id');
    Route::apiResource('clientes', ClienteController::class)->whereNumber('cliente')->names('api.clientes');
    Route::get('/membresias', [MembresiaController::class, 'index']);
    Route::post('/membresias', [MembresiaController::class, 'store']);
    Route::get('/membresias/papelera', [MembresiaController::class, 'papelera']);
    Route::post('/membresias/{id}/restaurar', [MembresiaController::class, 'restaurar'])->whereNumber('id');
    Route::get('/membresias/{membresia}', [MembresiaController::class, 'show'])->whereNumber('membresia');
    Route::put('/membresias/{membresia}', [MembresiaController::class, 'update'])->whereNumber('membresia');
    Route::delete('/membresias/{membresia}', [MembresiaController::class, 'destroy'])->whereNumber('membresia');
    Route::post('/pagos', [PagoController::class, 'store']);
    Route::post('/pagos/{pago}/confirmar', [PagoController::class, 'confirmar'])->whereNumber('pago');
    Route::post('/asistencias', [AsistenciaController::class, 'store']);
    Route::post('/asistencias/{asistencia}/salida', [AsistenciaController::class, 'salida'])->whereNumber('asistencia');
    });

    Route::middleware('rol:admin,entrenador')->group(function (): void {
    Route::get('/ejercicios/papelera', [EjercicioController::class, 'papelera']);
    Route::post('/ejercicios/{id}/restaurar', [EjercicioController::class, 'restaurar'])->whereNumber('id');
    Route::apiResource('ejercicios', EjercicioController::class)->whereNumber('ejercicio')->names('api.ejercicios');
    });
});
