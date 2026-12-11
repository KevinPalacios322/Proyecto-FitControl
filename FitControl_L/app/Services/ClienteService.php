<?php

namespace App\Services;

use App\Models\Cliente;
use Illuminate\Support\Facades\DB;

class ClienteService
{
    public function crear(array $datos): Cliente
    {
        return DB::transaction(function () use ($datos): Cliente {
            $ultimoId = Cliente::withTrashed()->lockForUpdate()->orderByDesc('id')->value('id') ?? 0;
            $datos['numero_socio'] = sprintf('SOC-%06d', $ultimoId + 1);
            $cliente = new Cliente($datos);
            $cliente->save();

            return $cliente;
        });
    }

    public function actualizar(Cliente $cliente, array $datos): Cliente
    {
        return DB::transaction(function () use ($cliente, $datos): Cliente {
            $cliente = Cliente::lockForUpdate()->findOrFail($cliente->id);
            $cliente->fill($datos);
            $cliente->save();

            return $cliente;
        });
    }

    public function eliminar(Cliente $cliente): void
    {
        DB::transaction(function () use ($cliente): void {
            Cliente::lockForUpdate()->findOrFail($cliente->id)->delete();
        });
    }

    public function restaurar(int $id): Cliente
    {
        return DB::transaction(function () use ($id): Cliente {
            $cliente = Cliente::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $cliente->restore();

            return $cliente;
        });
    }
}
