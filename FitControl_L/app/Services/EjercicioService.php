<?php

namespace App\Services;

use App\Models\Ejercicio;
use Illuminate\Support\Facades\DB;

class EjercicioService
{
    public function crear(array $datos): Ejercicio
    {
        return DB::transaction(function () use ($datos): Ejercicio {
            $ejercicio = new Ejercicio($datos);
            $ejercicio->save();
            $ejercicio->equipamientos()->sync($datos['equipamientos']);

            return $ejercicio;
        });
    }

    public function actualizar(Ejercicio $ejercicio, array $datos): Ejercicio
    {
        return DB::transaction(function () use ($ejercicio, $datos): Ejercicio {
            $ejercicio = Ejercicio::lockForUpdate()->findOrFail($ejercicio->id);
            $ejercicio->fill($datos);
            $ejercicio->save();
            $ejercicio->equipamientos()->sync($datos['equipamientos']);

            return $ejercicio;
        });
    }

    public function eliminar(Ejercicio $ejercicio): void
    {
        DB::transaction(function () use ($ejercicio): void {
            Ejercicio::lockForUpdate()->findOrFail($ejercicio->id)->delete();
        });
    }

    public function restaurar(int $id): Ejercicio
    {
        return DB::transaction(function () use ($id): Ejercicio {
            $ejercicio = Ejercicio::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $ejercicio->restore();

            return $ejercicio;
        });
    }
}
