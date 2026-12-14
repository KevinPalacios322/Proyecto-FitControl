<?php

namespace Database\Seeders;

use App\Models\Equipamiento;
use App\Models\EstadoEjercicio;
use App\Models\EstadoMembresia;
use App\Models\EstadoPago;
use App\Models\GrupoMuscular;
use App\Models\MetodoPago;
use App\Models\TipoMembresia;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        Auth::login(User::where('username', 'admin')->firstOrFail());

        $this->crearTiposMembresia();
        $this->crearEstadosMembresia();
        $this->crearMetodosPago();
        $this->crearEstadosPago();
        $this->crearGruposMusculares();
        $this->crearEquipamientos();
        $this->crearEstadosEjercicio();
    }

    private function crearTiposMembresia(): void
    {
        foreach ([
            ['codigo' => 'mensual', 'nombre' => 'Mensual', 'duracion_dias' => 30, 'precio_base' => 650, 'incluye_entrenador' => false, 'activo' => true],
            ['codigo' => 'mensual_asesorado', 'nombre' => 'Mensual asesorado', 'duracion_dias' => 30, 'precio_base' => 1100, 'incluye_entrenador' => true, 'activo' => true],
            ['codigo' => 'trimestral', 'nombre' => 'Trimestral', 'duracion_dias' => 90, 'precio_base' => 1800, 'incluye_entrenador' => false, 'activo' => true],
            ['codigo' => 'anual', 'nombre' => 'Anual', 'duracion_dias' => 365, 'precio_base' => 6500, 'activo' => true],
        ] as $tipo) {
            TipoMembresia::updateOrCreate(['codigo' => $tipo['codigo']], $tipo);
        }
    }

    private function crearEstadosMembresia(): void
    {
        foreach ([
            ['codigo' => EstadoMembresia::PENDIENTE, 'nombre' => 'Pendiente de pago', 'permite_acceso' => false],
            ['codigo' => EstadoMembresia::ACTIVA, 'nombre' => 'Activa', 'permite_acceso' => true],
            ['codigo' => EstadoMembresia::VENCIDA, 'nombre' => 'Vencida', 'permite_acceso' => false],
            ['codigo' => EstadoMembresia::CANCELADA, 'nombre' => 'Cancelada', 'permite_acceso' => false],
        ] as $estado) {
            EstadoMembresia::updateOrCreate(['codigo' => $estado['codigo']], $estado);
        }
    }

    private function crearMetodosPago(): void
    {
        foreach ([
            ['codigo' => 'efectivo', 'nombre' => 'Efectivo', 'requiere_referencia' => false, 'activo' => true],
            ['codigo' => 'transferencia', 'nombre' => 'Transferencia', 'requiere_referencia' => true, 'activo' => true],
            ['codigo' => 'tarjeta', 'nombre' => 'Tarjeta', 'requiere_referencia' => true, 'activo' => true],
        ] as $metodo) {
            MetodoPago::updateOrCreate(['codigo' => $metodo['codigo']], $metodo);
        }
    }

    private function crearEstadosPago(): void
    {
        foreach ([
            ['codigo' => EstadoPago::PENDIENTE, 'nombre' => 'Pendiente'],
            ['codigo' => EstadoPago::CONFIRMADO, 'nombre' => 'Confirmado'],
            ['codigo' => EstadoPago::ANULADO, 'nombre' => 'Anulado'],
        ] as $estado) {
            EstadoPago::updateOrCreate(['codigo' => $estado['codigo']], $estado);
        }
    }

    private function crearGruposMusculares(): void
    {
        foreach ([
            ['codigo' => 'pecho', 'nombre' => 'Pecho', 'activo' => true],
            ['codigo' => 'espalda', 'nombre' => 'Espalda', 'activo' => true],
            ['codigo' => 'piernas', 'nombre' => 'Piernas', 'activo' => true],
            ['codigo' => 'hombros', 'nombre' => 'Hombros', 'activo' => true],
            ['codigo' => 'biceps', 'nombre' => 'Bíceps', 'activo' => true],
            ['codigo' => 'triceps', 'nombre' => 'Tríceps', 'activo' => true],
            ['codigo' => 'braquial', 'nombre' => 'Braquial', 'activo' => true],
            ['codigo' => 'antebrazos', 'nombre' => 'Antebrazos', 'activo' => true],
            ['codigo' => 'brazos', 'nombre' => 'Brazos (legado)', 'activo' => false],
            ['codigo' => 'core', 'nombre' => 'Core', 'activo' => true],
        ] as $grupo) {
            GrupoMuscular::updateOrCreate(['codigo' => $grupo['codigo']], $grupo);
        }
    }

    private function crearEquipamientos(): void
    {
        foreach ([
            ['codigo' => 'peso_corporal', 'nombre' => 'Peso corporal', 'activo' => true],
            ['codigo' => 'mancuernas', 'nombre' => 'Mancuernas', 'activo' => true],
            ['codigo' => 'barra', 'nombre' => 'Barra', 'activo' => true],
            ['codigo' => 'maquina', 'nombre' => 'Máquina', 'activo' => true],
            ['codigo' => 'banda_elastica', 'nombre' => 'Banda elástica', 'activo' => true],
            ['codigo' => 'banco', 'nombre' => 'Banco', 'activo' => true],
        ] as $equipamiento) {
            Equipamiento::updateOrCreate(['codigo' => $equipamiento['codigo']], $equipamiento);
        }
    }

    private function crearEstadosEjercicio(): void
    {
        foreach ([
            ['codigo' => EstadoEjercicio::ACTIVO, 'nombre' => 'Activo'],
            ['codigo' => EstadoEjercicio::INACTIVO, 'nombre' => 'Inactivo'],
        ] as $estado) {
            EstadoEjercicio::updateOrCreate(['codigo' => $estado['codigo']], $estado);
        }
    }
}
