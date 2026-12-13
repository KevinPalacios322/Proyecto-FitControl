<?php
namespace Database\Seeders;
use App\Models\{Ejercicio,Equipamiento,EstadoEjercicio,GrupoMuscular,User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
class EjercicioDemoSeeder extends Seeder {
 public function run(): void {
  Auth::login(User::where('username','admin')->firstOrFail()); $activo=EstadoEjercicio::where('codigo',EstadoEjercicio::ACTIVO)->firstOrFail();
  $grupos=[
   'pecho'=>[['Press de banca','Press inclinado con barra','Press inclinado con mancuernas','Aperturas con mancuernas','Cruce de poleas','Fondos para pecho','Press en maquina','Flexiones','Press declinado','Pullover con mancuerna'],['barra','banco']],
   'espalda'=>[['Dominadas','Jalon al pecho','Remo con barra','Remo con mancuerna','Remo en cable','Peso muerto','Pullover en polea','Remo en maquina','Jalon cerrado','Hiperextensiones'],['mancuernas','banco']],
   'piernas'=>[['Sentadilla con barra','Prensa de piernas','Peso muerto rumano','Zancadas','Extension de cuadriceps','Curl femoral','Elevacion de talones','Sentadilla goblet','Hip thrust','Sentadilla bulgara'],['barra','banco']],
   'hombros'=>[['Press militar','Press con mancuernas','Elevaciones laterales','Elevaciones frontales','Pajaro con mancuernas','Face pull','Remo al menton','Press Arnold','Elevacion lateral en cable','Encogimientos'],['mancuernas']],
   'brazos'=>[['Curl con barra','Curl martillo','Curl concentrado','Curl predicador','Extension francesa','Jalon de triceps','Fondos de triceps','Patada de triceps','Curl en cable','Extension en cable'],['mancuernas']],
   'core'=>[['Plancha frontal','Plancha lateral','Crunch abdominal','Elevacion de piernas','Russian twist','Mountain climbers','Ab wheel','Dead bug','Bicicleta abdominal','Pallof press'],['peso_corporal']]
  ]; $n=1;
  foreach($grupos as $codigo=>[$nombres,$equipos]){ $grupo=GrupoMuscular::where('codigo',$codigo)->firstOrFail(); $ids=Equipamiento::whereIn('codigo',$equipos)->pluck('id')->all(); foreach($nombres as $nombre){$e=Ejercicio::updateOrCreate(['codigo'=>'EJ-'.str_pad((string)$n,3,'0',STR_PAD_LEFT)],['nombre'=>$nombre,'descripcion'=>'Ejercicio para '.$grupo->nombre.'.','instrucciones'=>'Realiza el movimiento de forma controlada y con tecnica correcta.','grupo_muscular_id'=>$grupo->id,'estado_ejercicio_id'=>$activo->id]);$e->equipamientos()->sync($ids);$n++;}}
 }
}
