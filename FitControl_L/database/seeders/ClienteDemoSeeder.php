<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\EstadoCliente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class ClienteDemoSeeder extends Seeder
{
    public function run(): void
    {
        Auth::login(User::where('username', 'admin')->firstOrFail());
        $activo = EstadoCliente::where('codigo', EstadoCliente::ACTIVO)->firstOrFail();
        $inactivo = EstadoCliente::where('codigo', EstadoCliente::INACTIVO)->firstOrFail();
        $rolCliente = Rol::where('codigo', Rol::CLIENTE)->firstOrFail();

        foreach ([
            ['estado_cliente_id' => $activo->id, 'numero_socio' => 'SOC-DEMO-001', 'nombre' => 'Ana', 'apellido' => 'Martínez', 'documento_identidad' => '0801-1990-00001', 'telefono' => '9999-1001', 'correo' => 'ana.martinez@fitcontrol.test', 'fecha_nacimiento' => '1990-05-12'],
            ['estado_cliente_id' => $activo->id, 'numero_socio' => 'SOC-DEMO-002', 'nombre' => 'Carlos', 'apellido' => 'López', 'documento_identidad' => '0801-1988-00002', 'telefono' => '9999-1002', 'correo' => 'carlos.lopez@fitcontrol.test', 'fecha_nacimiento' => '1988-09-25'],
            ['estado_cliente_id' => $inactivo->id, 'numero_socio' => 'SOC-DEMO-003', 'nombre' => 'Marta', 'apellido' => 'Rivera', 'documento_identidad' => '0801-1985-00003', 'telefono' => '9999-1003', 'correo' => 'marta.rivera@fitcontrol.test', 'fecha_nacimiento' => '1985-02-18'],
        ] as $datos) {
            $usuario = User::updateOrCreate(['email' => $datos['correo']], ['rol_id' => $rolCliente->id, 'name' => "{$datos['nombre']} {$datos['apellido']}", 'username' => 'cliente'.substr($datos['numero_socio'], -3), 'password' => '12345678']);
            $datos['user_id'] = $usuario->id;
            Cliente::updateOrCreate(['documento_identidad' => $datos['documento_identidad']], $datos);
        }

        $entrenador = User::where('username', 'entrenador')->firstOrFail();
        $entrenador->clientesAsignados()->sync(Cliente::pluck('id')->all());
    }
}
