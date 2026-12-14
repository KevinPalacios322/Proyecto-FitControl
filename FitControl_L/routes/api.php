<?php

use App\Http\Controllers\Api\AsistenciaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\MembresiaController;
use App\Http\Controllers\Api\PagoController;
use App\Http\Controllers\Api\EjercicioController;
use App\Http\Controllers\Api\RutinaController;
use App\Http\Controllers\Api\EntrenamientoController;
use App\Http\Controllers\Api\ProgresoController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\AsignacionEntrenadorController;
use App\Http\Controllers\Api\EntrenadorController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::middleware('rol:admin,recepcionista')->group(function (): void {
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
    Route::post('/pagos/{pago}/anular', [PagoController::class, 'anular'])->whereNumber('pago');
    Route::post('/asistencias', [AsistenciaController::class, 'store']);
    Route::post('/asistencias/{asistencia}/salida', [AsistenciaController::class, 'salida'])->whereNumber('asistencia');
    });

    Route::middleware('rol:admin,entrenador')->group(function (): void {
    Route::get('/ejercicios/papelera', [EjercicioController::class, 'papelera']);
    Route::post('/ejercicios/{id}/restaurar', [EjercicioController::class, 'restaurar'])->whereNumber('id');
    Route::apiResource('ejercicios', EjercicioController::class)->whereNumber('ejercicio')->names('api.ejercicios');
    });

    Route::middleware('rol:admin')->group(function (): void {
        Route::get('/usuarios', [UsuarioController::class, 'index']);
        Route::post('/usuarios', [UsuarioController::class, 'store']);
        Route::get('/usuarios/{usuario}', [UsuarioController::class, 'show'])->whereNumber('usuario');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->whereNumber('usuario');
    });

    Route::middleware('rol:admin,entrenador,cliente')->group(function (): void {
        Route::get('/rutinas', [RutinaController::class, 'index']);
        Route::post('/rutinas', [RutinaController::class, 'store']);
        Route::get('/rutinas/{rutina}', [RutinaController::class, 'show'])->whereNumber('rutina');
        Route::delete('/rutinas/{rutina}', [RutinaController::class, 'destroy'])->whereNumber('rutina');
        Route::post('/rutinas/{rutina}/dias/{dia}/ejercicios', [RutinaController::class, 'agregarEjercicio'])->whereNumber('rutina')->whereNumber('dia');
    });

    Route::middleware('rol:cliente')->group(function (): void {
        Route::get('/entrenamientos', [EntrenamientoController::class, 'index']);
        Route::get('/entrenamientos/actividad', [EntrenamientoController::class, 'actividad']);
        Route::get('/entrenamientos/historial', [EntrenamientoController::class, 'historial']);
        Route::get('/entrenamientos/{dia}', [EntrenamientoController::class, 'show'])->whereNumber('dia');
        Route::post('/entrenamientos/{dia}', [EntrenamientoController::class, 'store'])->whereNumber('dia');
        Route::get('/progreso', [ProgresoController::class, 'index']);
        Route::put('/progreso/objetivo', [ProgresoController::class, 'guardarObjetivo']);
        Route::post('/progreso/registro', [ProgresoController::class, 'guardarRegistro']);
    });

    Route::middleware('rol:admin,recepcionista')->group(function (): void {
        Route::get('/asignaciones-entrenador', [AsignacionEntrenadorController::class, 'index']);
        Route::post('/asignaciones-entrenador', [AsignacionEntrenadorController::class, 'store']);
    });

    Route::middleware('rol:entrenador')->group(function (): void {
        Route::get('/mis-clientes', [EntrenadorController::class, 'clientes']);
        Route::get('/mis-clientes/{cliente}', [EntrenadorController::class, 'show'])->whereNumber('cliente');
        Route::post('/mis-clientes/{cliente}/notas', [EntrenadorController::class, 'guardarNota'])->whereNumber('cliente');
    });
});
