<?php

namespace App\Services;

use App\Models\EstadoMembresia;
use App\Models\Cliente;
use App\Models\Membresia;
use App\Models\TipoMembresia;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MembresiaService
{
    public function crear(array $datos): Membresia
    {
        $membresia = DB::transaction(function () use ($datos): Membresia {
            $cliente = Cliente::with('usuario')->findOrFail($datos['cliente_id']);
            $tieneMembresia = Membresia::where('cliente_id', $datos['cliente_id'])->whereDate('fecha_fin', '>=', today())->whereHas('estadoMembresia', fn ($estado) => $estado->whereIn('codigo', [EstadoMembresia::PENDIENTE, EstadoMembresia::ACTIVA]))->lockForUpdate()->exists();
            if ($tieneMembresia) {
                throw ValidationException::withMessages(['cliente_id' => 'El cliente ya tiene una membresía activa o pendiente de pago.']);
            }
            $tipo = TipoMembresia::lockForUpdate()->findOrFail($datos['tipo_membresia_id']);
            $estado = EstadoMembresia::where('codigo', EstadoMembresia::PENDIENTE)->lockForUpdate()->firstOrFail();
            $ultimoId = Membresia::withTrashed()->lockForUpdate()->orderByDesc('id')->value('id') ?? 0;
            $inicio = Carbon::parse($datos['fecha_inicio']);
            $membresia = new Membresia(['codigo' => sprintf('MEM-%06d', $ultimoId + 1), 'cliente_id' => $datos['cliente_id'], 'tipo_membresia_id' => $tipo->id, 'estado_membresia_id' => $estado->id, 'fecha_inicio' => $inicio, 'fecha_fin' => $inicio->copy()->addDays($tipo->duracion_dias), 'precio_contratado' => $datos['precio_contratado'] ?? $tipo->precio_base]);
            $membresia->save();

            return $membresia;
        });

        return $membresia;
    }

    public function actualizar(Membresia $membresia, array $datos): Membresia
    {
        return DB::transaction(function () use ($membresia, $datos): Membresia {
            $membresia = Membresia::lockForUpdate()->findOrFail($membresia->id);
            if (! $membresia->estadoMembresia()->where('codigo', EstadoMembresia::PENDIENTE)->exists() || $membresia->pagos()->exists()) {
                throw ValidationException::withMessages(['membresia' => 'Solo se pueden modificar membresías pendientes sin pagos registrados.']);
            }
            $tipo = TipoMembresia::lockForUpdate()->findOrFail($datos['tipo_membresia_id']);
            $inicio = Carbon::parse($datos['fecha_inicio']);

            $membresia->fill([
                'cliente_id' => $datos['cliente_id'],
                'tipo_membresia_id' => $tipo->id,
                'fecha_inicio' => $inicio,
                'fecha_fin' => $inicio->copy()->addDays($tipo->duracion_dias),
                'precio_contratado' => $datos['precio_contratado'] ?? $membresia->precio_contratado,
            ]);
            $membresia->save();

            return $membresia;
        });
    }

    public function eliminar(Membresia $membresia): void
    {
        DB::transaction(function () use ($membresia): void {
            Membresia::lockForUpdate()->findOrFail($membresia->id)->delete();
        });
    }

    public function restaurar(int $id): Membresia
    {
        return DB::transaction(function () use ($id): Membresia {
            $membresia = Membresia::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $membresia->restore();

            return $membresia;
        });
    }
}
