<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class ClienteDemoSeeder extends Seeder
{
    public function run(): void
    {
        Auth::login(User::where('username', 'admin')->firstOrFail());
        $rolCliente = Rol::where('codigo', Rol::CLIENTE)->firstOrFail();

        foreach ([
            ['numero_socio' => 'SOC-DEMO-001', 'nombre' => 'Ana', 'apellido' => 'Martínez', 'documento_identidad' => '0801-1990-00001', 'telefono' => '9999-1001', 'correo' => 'ana.martinez@fitcontrol.test', 'fecha_nacimiento' => '1990-05-12'],
            ['numero_socio' => 'SOC-DEMO-002', 'nombre' => 'Carlos', 'apellido' => 'López', 'documento_identidad' => '0801-1988-00002', 'telefono' => '9999-1002', 'correo' => 'carlos.lopez@fitcontrol.test', 'fecha_nacimiento' => '1988-09-25'],
            ['numero_socio' => 'SOC-DEMO-003', 'nombre' => 'Marta', 'apellido' => 'Rivera', 'documento_identidad' => '0801-1985-00003', 'telefono' => '9999-1003', 'correo' => 'marta.rivera@fitcontrol.test', 'fecha_nacimiento' => '1985-02-18'],
            ['numero_socio' => 'SOC-DEMO-004', 'nombre' => 'Lucía', 'apellido' => 'Castro', 'documento_identidad' => '0801-1992-00004', 'telefono' => '9999-1004', 'correo' => 'lucia.castro@fitcontrol.test', 'fecha_nacimiento' => '1992-11-03'],
        ] as $datos) {
            $usuario = User::updateOrCreate(['email' => $datos['correo']], ['rol_id' => $rolCliente->id, 'name' => "{$datos['nombre']} {$datos['apellido']}", 'username' => 'cliente'.substr($datos['numero_socio'], -3), 'password' => '12345678', 'email_verified_at' => now()]);
            $datos['user_id'] = $usuario->id;
            Cliente::updateOrCreate(['documento_identidad' => $datos['documento_identidad']], $datos);
        }

    }
}
