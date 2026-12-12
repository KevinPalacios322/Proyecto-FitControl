<?php

namespace App\Services;

use App\Models\Cliente;
use App\Models\Ejercicio;
use App\Models\RegistroEjercicio;
use App\Models\RegistroSerie;
use App\Models\Rol;
use App\Models\Rutina;
use App\Models\RutinaDia;
use App\Models\RutinaEjercicio;
use App\Models\SesionEntrenamiento;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RutinaService
{
    public function puedeGestionar(User $usuario, Cliente $cliente): bool
    {
        if ($usuario->tieneRol(Rol::ADMIN)) {
            return true;
        }

        if ($usuario->tieneRol(Rol::CLIENTE)) {
            return $usuario->cliente?->id === $cliente->id;
        }

        return $usuario->tieneRol(Rol::ENTRENADOR) && $usuario->clientesAsignados()->whereKey($cliente->id)->exists();
    }

    public function crear(User $usuario, array $datos): Rutina
    {
        $cliente = Cliente::findOrFail($datos['cliente_id']);

        if (! $this->puedeGestionar($usuario, $cliente)) {
            abort(403);
        }

        return DB::transaction(function () use ($datos): Rutina {
            if (Rutina::where('cliente_id', $datos['cliente_id'])->lockForUpdate()->count() >= 3) {
                throw ValidationException::withMessages(['nombre' => 'El cliente ya tiene el máximo de tres rutinas. Elimina una para crear otra.']);
            }

            $rutina = new Rutina(['cliente_id' => $datos['cliente_id'], 'nombre' => $datos['nombre'], 'descripcion' => $datos['descripcion'] ?? null, 'activa' => true]);
            $rutina->save();
            foreach (RutinaDia::DIAS as $numero => $nombre) {
                (new RutinaDia(['rutina_id' => $rutina->id, 'dia_semana' => $numero, 'titulo' => $nombre]))->save();
            }

            return $rutina;
        });
    }

    public function eliminar(User $usuario, Rutina $rutina): void
    {
        $rutina->loadMissing('cliente');
        if (! $this->puedeGestionar($usuario, $rutina->cliente)) {
            abort(403);
        }

        DB::transaction(fn () => Rutina::lockForUpdate()->findOrFail($rutina->id)->delete());
    }

    public function agregarEjercicio(User $usuario, RutinaDia $dia, array $datos): RutinaEjercicio
    {
        $dia->loadMissing('rutina.cliente');
        if (! $this->puedeGestionar($usuario, $dia->rutina->cliente)) {
            abort(403);
        }

        return DB::transaction(function () use ($dia, $datos): RutinaEjercicio {
            $orden = ($dia->ejercicios()->withTrashed()->max('orden') ?? 0) + 1;
            $registro = new RutinaEjercicio($datos + ['rutina_dia_id' => $dia->id, 'orden' => $orden]);
            $registro->save();

            return $registro;
        });
    }

    public function registrar(User $usuario, RutinaDia $dia, array $series): SesionEntrenamiento
    {
        $cliente = $usuario->cliente;
        if (! $cliente || $dia->rutina->cliente_id !== $cliente->id) {
            abort(403);
        }

        return DB::transaction(function () use ($cliente, $dia, $series): SesionEntrenamiento {
            $sesion = SesionEntrenamiento::firstOrCreate(['cliente_id' => $cliente->id, 'rutina_dia_id' => $dia->id, 'fecha' => today()]);
            foreach ($series as $rutinaEjercicioId => $registros) {
                $registro = RegistroEjercicio::firstOrCreate(['sesion_entrenamiento_id' => $sesion->id, 'rutina_ejercicio_id' => $rutinaEjercicioId]);
                foreach ($registros as $numero => $datos) {
                    RegistroSerie::updateOrCreate(['registro_ejercicio_id' => $registro->id, 'numero' => $numero + 1], ['peso' => $datos['peso'] ?: null, 'repeticiones' => $datos['repeticiones'], 'descanso_segundos' => $datos['descanso_segundos'] ?: null]);
                }
            }
            $sesion->finalizada_en = now();
            $sesion->save();

            return $sesion;
        });
    }
}
