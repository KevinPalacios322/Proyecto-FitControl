<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ClienteController;
use App\Http\Controllers\Web\MembresiaController;
use App\Http\Controllers\Web\PagoController;
use App\Http\Controllers\Web\AsistenciaController;
use App\Http\Controllers\Web\EjercicioController;
use App\Http\Controllers\Web\PerfilController;
use App\Http\Controllers\Web\RutinaController;
use App\Http\Controllers\Web\EntrenamientoController;
use App\Http\Controllers\Web\ProgresoController;
use App\Http\Controllers\Web\AsignacionEntrenadorController;
use App\Http\Controllers\Web\MisClientesController;
use App\Http\Controllers\Web\UsuarioController;
use App\Http\Controllers\Web\PasswordResetController;
use App\Http\Controllers\Web\ReporteController;
use App\Http\Controllers\Web\EmailVerificationController;
use App\Http\Controllers\Web\TarjetaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    Route::get('/verificar-correo', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/verificar-correo/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/verificar-correo/reenvio', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.resend');
    Route::get('/recuperar-contrasena', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/recuperar-contrasena', [PasswordResetController::class, 'store'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/restablecer-contrasena/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/restablecer-contrasena', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/mi-perfil', [PerfilController::class, 'show'])->name('perfil.show');
    Route::get('/pagos/{pago}/recibo', [PagoController::class, 'recibo'])->name('pagos.recibo');
    Route::middleware('rol:admin,entrenador,cliente')->group(function (): void {
        Route::get('/rutinas', [RutinaController::class, 'index'])->name('rutinas.index');
        Route::get('/rutinas/create', [RutinaController::class, 'create'])->name('rutinas.create');
        Route::post('/rutinas', [RutinaController::class, 'store'])->name('rutinas.store');
        Route::get('/rutinas/{rutina}', [RutinaController::class, 'show'])->name('rutinas.show');
        Route::delete('/rutinas/{rutina}', [RutinaController::class, 'destroy'])->name('rutinas.destroy');
        Route::post('/rutinas/{rutina}/dias/{dia}/ejercicios', [RutinaController::class, 'agregarEjercicio'])->name('rutinas.dias.ejercicios.store');
    });
    Route::middleware('rol:cliente')->group(function (): void {
        Route::post('/mi-perfil/foto', [PerfilController::class, 'actualizarFoto'])->name('perfil.foto.update');
        Route::get('/progreso', [ProgresoController::class, 'index'])->name('progreso.index');
        Route::post('/progreso/objetivo', [ProgresoController::class, 'guardarObjetivo'])->name('progreso.objetivo');
        Route::post('/progreso/registro', [ProgresoController::class, 'guardarRegistro'])->name('progreso.registro');
        Route::get('/entrenamientos', [EntrenamientoController::class, 'index'])->name('entrenamientos.index');
        Route::get('/entrenamientos/actividad', [EntrenamientoController::class, 'actividad'])->name('entrenamientos.actividad');
        Route::get('/entrenamientos/historial', [EntrenamientoController::class, 'historial'])->name('entrenamientos.historial');
        Route::get('/entrenamientos/{dia}', [EntrenamientoController::class, 'show'])->name('entrenamientos.show');
        Route::post('/entrenamientos/{dia}', [EntrenamientoController::class, 'store'])->name('entrenamientos.store');
    });

    Route::middleware('rol:admin,recepcionista')->group(function (): void {
    Route::get('/asignaciones-entrenador', [AsignacionEntrenadorController::class, 'index'])->name('asignaciones.entrenador.index');
    Route::post('/asignaciones-entrenador', [AsignacionEntrenadorController::class, 'store'])->name('asignaciones.entrenador.store');
    Route::get('/clientes/papelera', [ClienteController::class, 'papelera'])->name('clientes.papelera');
    Route::post('/clientes/{id}/restaurar', [ClienteController::class, 'restaurar'])->whereNumber('id')->name('clientes.restaurar');
    Route::get('/clientes/{cliente}/tarjeta', [TarjetaController::class, 'edit'])->name('clientes.tarjeta.edit');
    Route::post('/clientes/{cliente}/tarjeta', [TarjetaController::class, 'update'])->name('clientes.tarjeta.update');
    Route::post('/clientes/{cliente}/reenviar-verificacion', [ClienteController::class, 'reenviarVerificacion'])->name('clientes.verificacion.reenviar');
    Route::resource('clientes', ClienteController::class);
    Route::get('/clientes/{cliente}/membresias/create', [MembresiaController::class, 'createParaCliente'])->name('clientes.membresias.create');
    Route::post('/clientes/{cliente}/membresias', [MembresiaController::class, 'storeParaCliente'])->name('clientes.membresias.store');
    Route::get('/membresias', [MembresiaController::class, 'index'])->name('membresias.index');
    Route::get('/membresias/tipos/{tipo}', [MembresiaController::class, 'tipo'])->name('membresias.tipo');
    Route::get('/membresias/create', [MembresiaController::class, 'create'])->name('membresias.create');
    Route::post('/membresias', [MembresiaController::class, 'store'])->name('membresias.store');
    Route::get('/membresias/{membresia}/edit', [MembresiaController::class, 'edit'])->name('membresias.edit');
    Route::put('/membresias/{membresia}', [MembresiaController::class, 'update'])->name('membresias.update');
    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    Route::get('/pagos/create', [PagoController::class, 'create'])->name('pagos.create');
    Route::post('/pagos', [PagoController::class, 'store'])->name('pagos.store');
    Route::post('/pagos/{pago}/confirmar', [PagoController::class, 'confirmar'])->name('pagos.confirmar');
    Route::post('/pagos/{pago}/anular', [PagoController::class, 'anular'])->name('pagos.anular');
    Route::get('/asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
    Route::post('/asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');
    Route::post('/asistencias/{asistencia}/salida', [AsistenciaController::class, 'salida'])->name('asistencias.salida');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    });

    Route::middleware('rol:admin')->group(function (): void {
        Route::post('/usuarios/{usuario}/reenviar-verificacion', [UsuarioController::class, 'reenviarVerificacion'])->name('usuarios.verificacion.reenviar');
        Route::resource('usuarios', UsuarioController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    });

    Route::middleware('rol:admin,entrenador')->group(function (): void {
    Route::get('/ejercicios/papelera', [EjercicioController::class, 'papelera'])->name('ejercicios.papelera');
    Route::post('/ejercicios/{id}/restaurar', [EjercicioController::class, 'restaurar'])->whereNumber('id')->name('ejercicios.restaurar');
    Route::resource('ejercicios', EjercicioController::class);
    });

    Route::middleware('rol:entrenador')->group(function (): void {
        Route::get('/mis-clientes', [MisClientesController::class, 'index'])->name('entrenador.clientes.index');
        Route::get('/mis-clientes/{cliente}', [MisClientesController::class, 'show'])->name('entrenador.clientes.show');
        Route::post('/mis-clientes/{cliente}/notas', [MisClientesController::class, 'guardarNota'])->name('entrenador.clientes.notas.store');
    });
});
