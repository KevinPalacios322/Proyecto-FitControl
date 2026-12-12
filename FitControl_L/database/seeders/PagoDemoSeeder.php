<?php

namespace Database\Seeders;

use App\Models\EstadoPago;
use App\Models\Membresia;
use App\Models\MetodoPago;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class PagoDemoSeeder extends Seeder
{
    public function run(): void
    {
        Auth::login(User::where('username', 'admin')->firstOrFail());
        $confirmado = EstadoPago::where('codigo', EstadoPago::CONFIRMADO)->firstOrFail();
        $pendiente = EstadoPago::where('codigo', EstadoPago::PENDIENTE)->firstOrFail();
        $anulado = EstadoPago::where('codigo', EstadoPago::ANULADO)->firstOrFail();
        $efectivo = MetodoPago::where('codigo', 'efectivo')->firstOrFail();
        $transferencia = MetodoPago::where('codigo', 'transferencia')->firstOrFail();
        $tarjeta = MetodoPago::where('codigo', 'tarjeta')->firstOrFail();

        foreach ([
            ['clave' => 'REC-DEMO-001', 'membresia_id' => Membresia::where('codigo', 'MEM-DEMO-001')->value('id'), 'metodo_pago_id' => $efectivo->id, 'estado_pago_id' => $confirmado->id, 'numero_recibo' => 'REC-DEMO-001', 'monto' => 1100, 'fecha_pago' => now()->subDays(10), 'referencia' => null],
            ['clave' => 'PAGO-DEMO-002', 'membresia_id' => Membresia::where('codigo', 'MEM-DEMO-002')->value('id'), 'metodo_pago_id' => $transferencia->id, 'estado_pago_id' => $pendiente->id, 'numero_recibo' => null, 'monto' => 1800, 'fecha_pago' => null, 'referencia' => 'TRF-DEMO-002'],
            ['clave' => 'REC-DEMO-003', 'membresia_id' => Membresia::where('codigo', 'MEM-DEMO-003')->value('id'), 'metodo_pago_id' => $tarjeta->id, 'estado_pago_id' => $anulado->id, 'numero_recibo' => 'REC-DEMO-003', 'monto' => 6500, 'fecha_pago' => now()->subDays(370), 'referencia' => 'TAR-DEMO-003'],
            ['clave' => 'REC-DEMO-004', 'membresia_id' => Membresia::where('codigo', 'MEM-DEMO-004')->value('id'), 'metodo_pago_id' => $efectivo->id, 'estado_pago_id' => $confirmado->id, 'numero_recibo' => 'REC-DEMO-004', 'monto' => 650, 'fecha_pago' => now()->subDays(70), 'referencia' => null],
        ] as $datos) {
            $clave = $datos['clave'];
            unset($datos['clave']);
            Pago::updateOrCreate(['membresia_id' => $datos['membresia_id']], $datos);
        }
    }
}
