<?php

namespace App\Services;

use App\Models\Cliente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ClienteService
{
    public function crear(array $datos): Cliente
    {
        $cliente = DB::transaction(function () use ($datos): Cliente {
            $ultimoId = Cliente::withTrashed()->lockForUpdate()->orderByDesc('id')->value('id') ?? 0;
            $credenciales = app(CredencialTemporalService::class);
            $temporal = $credenciales->password();
            $foto = isset($datos['foto']) ? $datos['foto']->store('perfiles', 'public') : null;
            $usuario = User::create(['rol_id' => Rol::where('codigo', Rol::CLIENTE)->valueOrFail('id'), 'name' => "{$datos['nombre']} {$datos['apellido']}", 'email' => $datos['correo'], 'foto' => $foto, 'username' => $credenciales->username("{$datos['nombre']} {$datos['apellido']}", substr($datos['fecha_nacimiento'], 0, 4)), 'password' => Hash::make($temporal), 'temporary_password' => $temporal]);
            $cliente = new Cliente(Arr::only($datos, ['nombre', 'apellido', 'documento_identidad', 'telefono', 'correo', 'fecha_nacimiento']) + ['user_id' => $usuario->id, 'numero_socio' => sprintf('SOC-%06d', $ultimoId + 1)]);
            $cliente->save();

            return $cliente;
        });

        $cliente->usuario->sendEmailVerificationNotification();

        return $cliente;
    }

    public function actualizar(Cliente $cliente, array $datos): Cliente
    {
        $resultado = DB::transaction(function () use ($cliente, $datos): array {
            $cliente = Cliente::lockForUpdate()->findOrFail($cliente->id);
            $cliente->fill(Arr::only($datos, ['nombre', 'apellido', 'documento_identidad', 'telefono', 'correo', 'fecha_nacimiento']));
            $cliente->save();
            $usuario = User::lockForUpdate()->findOrFail($cliente->user_id);
            $correoAnterior = $usuario->email;
            $usuario->fill(['name' => "{$cliente->nombre} {$cliente->apellido}", 'email' => $cliente->correo]);
            if (isset($datos['foto'])) {
                if ($usuario->foto) Storage::disk('public')->delete($usuario->foto);
                $usuario->foto = $datos['foto']->store('perfiles', 'public');
            }
            if ($correoAnterior !== $cliente->correo) $usuario->email_verified_at = null;
            if (! empty($datos['password'])) {
                $usuario->password = Hash::make($datos['password']);
            }
            $usuario->save();

            return ['cliente' => $cliente, 'debe_verificar' => $correoAnterior !== $cliente->correo];
        });

        return $resultado['cliente'];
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
