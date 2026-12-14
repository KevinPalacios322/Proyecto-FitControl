<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioApiSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fitcontrol.test'],
            [
                'rol_id' => Rol::where('codigo', Rol::ADMIN)->valueOrFail('id'),
                'name' => 'Administrador',
                'username' => 'admin',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'recepcion@fitcontrol.test'], 
            [
                'rol_id' => Rol::where('codigo', Rol::RECEPCIONISTA)->valueOrFail('id'), 
                'name' => 'Maria Lopez', 
                'username' => 'maria.lopez', 
                'password' => Hash::make('12345678'), 
                'email_verified_at' => now()
                ]);


        User::updateOrCreate(
            ['email' => 'juan.perez@fitcontrol.test'],
            [
                'rol_id' => Rol::where('codigo', Rol::ENTRENADOR)->valueOrFail('id'),
                'name' => 'Juan Pérez',
                'username' => 'juan.perez',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ],
        );
    }
}
