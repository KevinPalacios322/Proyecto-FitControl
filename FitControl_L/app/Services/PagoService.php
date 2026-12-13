<?php

namespace App\Services;

use App\Models\EstadoMembresia;
use App\Models\EstadoPago;
use App\Models\Membresia;
use App\Models\MetodoPago;
use App\Models\Pago;
use App\Notifications\ReciboPagoConfirmado;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class PagoService
{
    public function crear(array $datos): Pago
    {
        return DB::transaction(function () use ($datos): Pago {
            $metodo = MetodoPago::lockForUpdate()->findOrFail($datos['metodo_pago_id']);

            $membresia = Membresia::lockForUpdate()->findOrFail($datos['membresia_id']);

            if (Pago::where('membresia_id', $membresia->id)->lockForUpdate()->exists()) {
                throw new ConflictHttpException('La membresía ya tiene un pago registrado.');
            }

            if ((float) $datos['monto'] !== (float) $membresia->precio_contratado) {
                throw ValidationException::withMessages(['monto' => 'El monto debe coincidir con el precio contratado de la membresía.']);
            }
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
        $confirmado = DB::transaction(function () use ($pago): Pago {
            $pago = Pago::lockForUpdate()->findOrFail($pago->id);
            $estado = EstadoPago::where('codigo', EstadoPago::CONFIRMADO)->firstOrFail();
            $estadoMembresia = EstadoMembresia::where('codigo', EstadoMembresia::ACTIVA)->firstOrFail();
            $ultimo = Pago::withTrashed()
                ->whereRaw("numero_recibo REGEXP '^REC-[0-9]{6}$'")
                ->lockForUpdate()
                ->selectRaw('MAX(CAST(SUBSTRING(numero_recibo, 5) AS UNSIGNED)) as ultimo')
                ->value('ultimo') ?? 0;
            $pago->estado_pago_id = $estado->id;
            $pago->numero_recibo = sprintf('REC-%06d', $ultimo + 1);
            $pago->fecha_pago = now();
            $pago->save();
            $membresia = Membresia::lockForUpdate()->findOrFail($pago->membresia_id);
            $membresia->estado_membresia_id = $estadoMembresia->id;
            $membresia->save();

            return $pago;
        });
        $confirmado->load(['membresia.cliente', 'membresia.tipoMembresia', 'metodoPago']);
        $confirmado->membresia->cliente->usuario?->notify(new ReciboPagoConfirmado($confirmado));
        return $confirmado;
    }
}
