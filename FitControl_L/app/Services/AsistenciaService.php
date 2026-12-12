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
            if ($m->cliente_id != $d['cliente_id']) throw ValidationException::withMessages(['membresia_id' => 'La membresía no pertenece al cliente seleccionado.']);
            if (! $m->estadoMembresia->permite_acceso) throw ValidationException::withMessages(['membresia_id' => 'No se puede registrar asistencia: la membresía no está activa.']);
            if (! now()->between($m->fecha_inicio, $m->fecha_fin)) throw ValidationException::withMessages(['membresia_id' => 'No se puede registrar asistencia: la membresía está vencida. Renueva la membresía para permitir el acceso.']);
            if (! $pagada) throw ValidationException::withMessages(['membresia_id' => 'No se puede registrar asistencia: la membresía no tiene un pago confirmado.']);
            $a = new Asistencia($d + ['fecha_entrada' => now()]);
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
