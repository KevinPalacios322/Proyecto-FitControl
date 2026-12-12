<?php

namespace Database\Seeders;

use App\Models\Asistencia;
use App\Models\Cliente;
use App\Models\Membresia;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class AsistenciaDemoSeeder extends Seeder
{
    public function run(): void
    {
        Auth::login(User::where('username', 'admin')->firstOrFail());
        $cliente = Cliente::where('documento_identidad', '0801-1990-00001')->firstOrFail();
        $membresia = Membresia::where('codigo', 'MEM-DEMO-001')->firstOrFail();

        foreach ([
            ['fecha_entrada' => now()->subDays(2)->setTime(7, 15), 'fecha_salida' => now()->subDays(2)->setTime(8, 30), 'metodo_registro' => 'numero_socio', 'observaciones' => 'Entrenamiento de fuerza.'],
            ['fecha_entrada' => now()->subDay()->setTime(18, 0), 'fecha_salida' => now()->subDay()->setTime(19, 10), 'metodo_registro' => 'manual', 'observaciones' => 'Entrenamiento cardiovascular.'],
            ['fecha_entrada' => now()->setTime(6, 45), 'fecha_salida' => null, 'metodo_registro' => 'numero_socio', 'observaciones' => 'Asistencia abierta de demostración.'],
        ] as $datos) {
            Asistencia::updateOrCreate(['cliente_id' => $cliente->id, 'fecha_entrada' => $datos['fecha_entrada']], $datos + ['cliente_id' => $cliente->id, 'membresia_id' => $membresia->id]);
        }
    }
}
