<?php

namespace Database\Seeders;

use App\Models\{Ejercicio, Equipamiento, EstadoEjercicio, GrupoMuscular, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class EjercicioDemoSeeder extends Seeder
{
    public function run(): void
    {
        Auth::login(User::where('username', 'admin')->firstOrFail());
        $activo = EstadoEjercicio::where('codigo', EstadoEjercicio::ACTIVO)->firstOrFail();
        $grupos = [
            'pecho' => ['Press de banca', 'Press inclinado con barra', 'Press inclinado con mancuernas', 'Aperturas con mancuernas', 'Cruce de poleas', 'Fondos para pecho', 'Press en máquina', 'Flexiones', 'Press declinado', 'Pullover con mancuerna'],
            'espalda' => ['Dominadas', 'Jalón al pecho', 'Remo con barra', 'Remo con mancuerna', 'Remo en cable', 'Peso muerto', 'Pullover en polea', 'Remo en máquina', 'Jalón cerrado', 'Hiperextensiones'],
            'piernas' => ['Sentadilla con barra', 'Prensa de piernas', 'Peso muerto rumano', 'Zancadas', 'Extensión de cuádriceps', 'Curl femoral', 'Elevación de talones', 'Sentadilla goblet', 'Hip thrust', 'Sentadilla búlgara'],
            'hombros' => ['Press militar', 'Press con mancuernas', 'Elevaciones laterales', 'Elevaciones frontales', 'Pájaro con mancuernas', 'Face pull', 'Remo al mentón', 'Press Arnold', 'Elevación lateral en cable', 'Encogimientos'],
            'biceps' => ['Curl con barra', 'Curl con mancuerna', 'Curl concentrado', 'Curl predicador', 'Curl en cable', 'Curl inclinado', 'Curl araña', 'Curl Zottman', 'Curl con banda', 'Curl en máquina'],
            'triceps' => ['Extensión francesa', 'Jalón de tríceps', 'Fondos de tríceps', 'Patada de tríceps', 'Extensión en cable', 'Press cerrado', 'Rompecráneos', 'Extensión unilateral', 'Fondos en banco', 'Extensión con banda'],
            'braquial' => ['Curl martillo', 'Curl martillo cruzado', 'Curl reverso con barra', 'Curl martillo en cuerda', 'Curl martillo inclinado', 'Curl reverso en cable', 'Curl martillo alternado', 'Curl martillo sentado', 'Curl con agarre neutro', 'Curl reverso en máquina'],
            'antebrazos' => ['Curl de muñeca', 'Curl inverso de muñeca', 'Farmer walk', 'Agarre con disco', 'Pronación con mancuerna', 'Supinación con mancuerna', 'Rodillo de muñeca', 'Pinza con disco', 'Extensión de dedos', 'Agarre estático con barra'],
            'core' => ['Plancha frontal', 'Plancha lateral', 'Crunch abdominal', 'Elevación de piernas', 'Russian twist', 'Mountain climbers', 'Ab wheel', 'Dead bug', 'Bicicleta abdominal', 'Pallof press'],
        ];
        $n = 1;
        foreach ($grupos as $codigo => $nombres) {
            $grupo = GrupoMuscular::where('codigo', $codigo)->firstOrFail();
            foreach ($nombres as $nombre) {
                $ejercicio = Ejercicio::updateOrCreate(['codigo' => 'EJ-'.str_pad((string) $n, 3, '0', STR_PAD_LEFT)], ['nombre' => $nombre, 'descripcion' => 'Ejercicio para '.$grupo->nombre.'.', 'instrucciones' => 'Realiza el movimiento de forma controlada y con técnica correcta.', 'grupo_muscular_id' => $grupo->id, 'estado_ejercicio_id' => $activo->id]);
                $ejercicio->equipamientos()->sync(Equipamiento::whereIn('codigo', ['mancuernas', 'peso_corporal'])->pluck('id'));
                $n++;
            }
        }
    }
}
