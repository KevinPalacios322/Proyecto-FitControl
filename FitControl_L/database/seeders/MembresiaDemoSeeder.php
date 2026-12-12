<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\EstadoMembresia;
use App\Models\Membresia;
use App\Models\TipoMembresia;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class MembresiaDemoSeeder extends Seeder
{
    public function run(): void
    {
        Auth::login(User::where('username', 'admin')->firstOrFail());
        $ana = Cliente::where('documento_identidad', '0801-1990-00001')->firstOrFail();
        $carlos = Cliente::where('documento_identidad', '0801-1988-00002')->firstOrFail();
        $marta = Cliente::where('documento_identidad', '0801-1985-00003')->firstOrFail();
        $mensual = TipoMembresia::where('codigo', 'mensual')->firstOrFail();
        $trimestral = TipoMembresia::where('codigo', 'trimestral')->firstOrFail();
        $anual = TipoMembresia::where('codigo', 'anual')->firstOrFail();

        foreach ([
            ['codigo' => 'MEM-DEMO-001', 'cliente_id' => $ana->id, 'tipo_membresia_id' => $mensual->id, 'estado_membresia_id' => EstadoMembresia::where('codigo', EstadoMembresia::ACTIVA)->value('id'), 'fecha_inicio' => today()->subDays(10), 'fecha_fin' => today()->addDays(20), 'precio_contratado' => 650],
            ['codigo' => 'MEM-DEMO-002', 'cliente_id' => $carlos->id, 'tipo_membresia_id' => $trimestral->id, 'estado_membresia_id' => EstadoMembresia::where('codigo', EstadoMembresia::PENDIENTE)->value('id'), 'fecha_inicio' => today(), 'fecha_fin' => today()->addDays(90), 'precio_contratado' => 1800],
            ['codigo' => 'MEM-DEMO-003', 'cliente_id' => $marta->id, 'tipo_membresia_id' => $anual->id, 'estado_membresia_id' => EstadoMembresia::where('codigo', EstadoMembresia::VENCIDA)->value('id'), 'fecha_inicio' => today()->subDays(400), 'fecha_fin' => today()->subDays(35), 'precio_contratado' => 6500],
        ] as $datos) {
            Membresia::updateOrCreate(['codigo' => $datos['codigo']], $datos);
        }
    }
}
