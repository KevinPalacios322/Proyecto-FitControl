<?php

namespace Database\Seeders;

use App\Models\Ejercicio;
use App\Models\Equipamiento;
use App\Models\EstadoEjercicio;
use App\Models\GrupoMuscular;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class EjercicioDemoSeeder extends Seeder
{
    public function run(): void
    {
        Auth::login(User::where('username', 'admin')->firstOrFail());
        $activo = EstadoEjercicio::where('codigo', EstadoEjercicio::ACTIVO)->firstOrFail();
        $inactivo = EstadoEjercicio::where('codigo', EstadoEjercicio::INACTIVO)->firstOrFail();

        foreach ([
            ['codigo' => 'EJ-DEMO-001', 'nombre' => 'Press de banca', 'descripcion' => 'Ejercicio compuesto para pecho, hombros y tríceps.', 'instrucciones' => 'Acuéstese en el banco, baje la barra de forma controlada y empuje hasta extender los brazos.', 'grupo' => 'pecho', 'estado_ejercicio_id' => $activo->id, 'equipamientos' => ['barra', 'banco']],
            ['codigo' => 'EJ-DEMO-002', 'nombre' => 'Remo con mancuerna', 'descripcion' => 'Trabajo unilateral de espalda.', 'instrucciones' => 'Apoye una mano en el banco y lleve la mancuerna hacia la cadera sin girar el torso.', 'grupo' => 'espalda', 'estado_ejercicio_id' => $activo->id, 'equipamientos' => ['mancuernas', 'banco']],
            ['codigo' => 'EJ-DEMO-003', 'nombre' => 'Sentadilla con barra', 'descripcion' => 'Ejercicio compuesto para piernas.', 'instrucciones' => 'Descienda manteniendo la espalda neutra y empuje el suelo para volver a la posición inicial.', 'grupo' => 'piernas', 'estado_ejercicio_id' => $activo->id, 'equipamientos' => ['barra']],
            ['codigo' => 'EJ-DEMO-004', 'nombre' => 'Plancha frontal', 'descripcion' => 'Ejercicio isométrico para la zona media.', 'instrucciones' => 'Apoye antebrazos y puntas de los pies, manteniendo el cuerpo alineado.', 'grupo' => 'core', 'estado_ejercicio_id' => $activo->id, 'equipamientos' => ['peso_corporal']],
            ['codigo' => 'EJ-DEMO-005', 'nombre' => 'Elevación lateral con banda', 'descripcion' => 'Ejercicio de aislamiento para hombros.', 'instrucciones' => 'Eleve los brazos lateralmente hasta la altura de los hombros sin encogerlos.', 'grupo' => 'hombros', 'estado_ejercicio_id' => $inactivo->id, 'equipamientos' => ['banda_elastica']],
        ] as $datos) {
            $grupo = GrupoMuscular::where('codigo', $datos['grupo'])->firstOrFail();
            $equipamientos = Equipamiento::whereIn('codigo', $datos['equipamientos'])->pluck('id')->all();
            $ejercicio = Ejercicio::updateOrCreate(['codigo' => $datos['codigo']], ['nombre' => $datos['nombre'], 'descripcion' => $datos['descripcion'], 'instrucciones' => $datos['instrucciones'], 'grupo_muscular_id' => $grupo->id, 'estado_ejercicio_id' => $datos['estado_ejercicio_id']]);
            $ejercicio->equipamientos()->sync($equipamientos);
        }
    }
}
