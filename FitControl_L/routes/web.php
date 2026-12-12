<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ClienteController;
use App\Http\Controllers\Web\MembresiaController;
use App\Http\Controllers\Web\PagoController;
use App\Http\Controllers\Web\AsistenciaController;
use App\Http\Controllers\Web\EjercicioController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/clientes/papelera', [ClienteController::class, 'papelera'])->name('clientes.papelera');
    Route::post('/clientes/{id}/restaurar', [ClienteController::class, 'restaurar'])->whereNumber('id')->name('clientes.restaurar');
    Route::resource('clientes', ClienteController::class);
    Route::get('/membresias', [MembresiaController::class, 'index'])->name('membresias.index');
    Route::get('/membresias/create', [MembresiaController::class, 'create'])->name('membresias.create');
    Route::post('/membresias', [MembresiaController::class, 'store'])->name('membresias.store');
    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    Route::get('/pagos/create', [PagoController::class, 'create'])->name('pagos.create');
    Route::post('/pagos', [PagoController::class, 'store'])->name('pagos.store');
    Route::post('/pagos/{pago}/confirmar', [PagoController::class, 'confirmar'])->name('pagos.confirmar');
    Route::get('/asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
    Route::post('/asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');
    Route::post('/asistencias/{asistencia}/salida', [AsistenciaController::class, 'salida'])->name('asistencias.salida');
    Route::get('/ejercicios/papelera', [EjercicioController::class, 'papelera'])->name('ejercicios.papelera');
    Route::post('/ejercicios/{id}/restaurar', [EjercicioController::class, 'restaurar'])->whereNumber('id')->name('ejercicios.restaurar');
    Route::resource('ejercicios', EjercicioController::class);
});
