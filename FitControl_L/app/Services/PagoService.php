<?php

namespace App\Services;

use App\Models\EstadoPago;
use App\Models\MetodoPago;
use App\Models\Pago;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PagoService
{
    public function crear(array $datos): Pago
    {
        return DB::transaction(function () use ($datos): Pago {
            $metodo = MetodoPago::lockForUpdate()->findOrFail($datos['metodo_pago_id']);
            if ($metodo->requiere_referencia && ! $datos['referencia']) {
                throw ValidationException::withMessages(['referencia' => 'La referencia es obligatoria para este método.']);
            }$estado = EstadoPago::where('codigo', EstadoPago::PENDIENTE)->firstOrFail();
            $pago = new Pago($datos + ['estado_pago_id' => $estado->id]);
            $pago->save();

            return $pago;
        });
    }

    public function confirmar(Pago $pago): Pago
    {
        return DB::transaction(function () use ($pago): Pago {
            $pago = Pago::lockForUpdate()->findOrFail($pago->id);
            $estado = EstadoPago::where('codigo', EstadoPago::CONFIRMADO)->firstOrFail();
            $ultimo = Pago::withTrashed()->whereNotNull('numero_recibo')->lockForUpdate()->orderByDesc('id')->value('id') ?? 0;
            $pago->estado_pago_id = $estado->id;
            $pago->numero_recibo = sprintf('REC-%06d', $ultimo + 1);
            $pago->fecha_pago = now();
            $pago->save();

            return $pago;
        });
    }
}
