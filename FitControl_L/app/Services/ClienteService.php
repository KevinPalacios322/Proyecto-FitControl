<?php

namespace App\Services;

use App\Models\Cliente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClienteService
{
    public function crear(array $datos): Cliente
    {
        return DB::transaction(function () use ($datos): Cliente {
            $ultimoId = Cliente::withTrashed()->lockForUpdate()->orderByDesc('id')->value('id') ?? 0;
            $usuario = User::create(['rol_id' => Rol::where('codigo', Rol::CLIENTE)->valueOrFail('id'), 'name' => "{$datos['nombre']} {$datos['apellido']}", 'email' => $datos['correo'], 'username' => $datos['username'], 'password' => Hash::make($datos['password'])]);
            $cliente = new Cliente(Arr::only($datos, ['estado_cliente_id', 'nombre', 'apellido', 'documento_identidad', 'telefono', 'correo', 'fecha_nacimiento']) + ['user_id' => $usuario->id, 'numero_socio' => sprintf('SOC-%06d', $ultimoId + 1)]);
            $cliente->save();

            return $cliente;
        });
    }

    public function actualizar(Cliente $cliente, array $datos): Cliente
    {
        return DB::transaction(function () use ($cliente, $datos): Cliente {
            $cliente = Cliente::lockForUpdate()->findOrFail($cliente->id);
            $cliente->fill(Arr::only($datos, ['estado_cliente_id', 'nombre', 'apellido', 'documento_identidad', 'telefono', 'correo', 'fecha_nacimiento']));
            $cliente->save();
            $usuario = User::lockForUpdate()->findOrFail($cliente->user_id);
            $usuario->fill(['name' => "{$cliente->nombre} {$cliente->apellido}", 'email' => $cliente->correo, 'username' => $datos['username']]);
            if (! empty($datos['password'])) {
                $usuario->password = Hash::make($datos['password']);
            }
            $usuario->save();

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
