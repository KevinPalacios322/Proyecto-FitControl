<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            UsuarioApiSeeder::class,
            CatalogosSeeder::class,
            ClienteDemoSeeder::class,
            MembresiaDemoSeeder::class,
            PagoDemoSeeder::class,
            AsistenciaDemoSeeder::class,
            EjercicioDemoSeeder::class,
        ]);
    }
}
