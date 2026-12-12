<?php

namespace App\Services;

use App\Models\Asistencia;
use App\Models\EstadoPago;
use App\Models\Membresia;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AsistenciaService
{
    public function crear(array $d): Asistencia
    {
        return DB::transaction(function () use ($d): Asistencia {
            $m = Membresia::with('estadoMembresia')->lockForUpdate()->findOrFail($d['membresia_id']);
            $pagada = $m->pagos()->whereHas('estadoPago', fn ($q) => $q->where('codigo', EstadoPago::CONFIRMADO))->exists();
            if ($m->cliente_id != $d['cliente_id'] || ! $m->estadoMembresia->permite_acceso || ! now()->between($m->fecha_inicio, $m->fecha_fin) || ! $pagada) {
                throw ValidationException::withMessages(['membresia_id' => 'La membresía no permite registrar asistencia.']);
            }$a = new Asistencia($d + ['fecha_entrada' => now()]);
            $a->save();

            return $a;
        });
    }

    public function salida(Asistencia $a): Asistencia
    {
        $a->fecha_salida = now();
        $a->save();

        return $a;
    }
}
