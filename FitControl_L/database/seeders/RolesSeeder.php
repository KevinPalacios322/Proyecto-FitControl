<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['codigo' => Rol::ADMIN, 'nombre' => 'Administrador'],
            ['codigo' => Rol::ENTRENADOR, 'nombre' => 'Entrenador'],
            ['codigo' => Rol::RECEPCIONISTA, 'nombre' => 'Recepcionista'],
            ['codigo' => Rol::CLIENTE, 'nombre' => 'Cliente'],
        ] as $rol) {
            Rol::updateOrCreate(['codigo' => $rol['codigo']], $rol);
        }
    }
}
