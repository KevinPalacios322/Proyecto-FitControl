<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RegistroSerie;
use App\Models\RutinaDia;
use App\Models\SesionEntrenamiento;
use App\Services\RutinaService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EntrenamientoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $rutinas = $request->user()->cliente->rutinas()->with('dias.ejercicios.ejercicio')->get();
        return response()->json(['rutinas' => $rutinas]);
    }

    public function show(Request $request, RutinaDia $dia): JsonResponse
    {
        $dia->load('rutina.cliente', 'ejercicios.ejercicio');
        abort_unless($request->user()->cliente?->id === $dia->rutina->cliente_id, 403);
        return response()->json(['dia' => $dia]);
    }

    public function store(Request $request, RutinaDia $dia, RutinaService $service): JsonResponse
    {
        $dia->load('rutina', 'ejercicios');
        $datos = $request->validate(['series' => ['required', 'array'], 'series.*' => ['array'], 'series.*.*.peso' => ['nullable', 'numeric', 'min:0', 'max:9999.99'], 'series.*.*.repeticiones' => ['required', 'integer', 'min:0', 'max:1000'], 'series.*.*.descanso_segundos' => ['nullable', 'integer', 'min:0', 'max:3600']]);
        $esperados = $dia->ejercicios->pluck('id')->map(fn ($id) => (string) $id)->all();
        abort_unless(empty(array_diff(array_keys($datos['series']), $esperados)), 422);
        $sesion = $service->registrar($request->user(), $dia, $datos['series']);

        return response()->json(['message' => 'Entrenamiento registrado.', 'sesion' => $sesion->load('registrosEjercicio.series')], 201);
    }

    public function historial(Request $request): JsonResponse
    {
        $sesiones = SesionEntrenamiento::where('cliente_id', $request->user()->cliente->id)->with(['dia.rutina', 'registrosEjercicio.rutinaEjercicio.ejercicio', 'registrosEjercicio.series'])->whereNotNull('finalizada_en')->latest('fecha')->paginate(10);
        return response()->json($sesiones);
    }

    public function actividad(Request $request): JsonResponse
    {
        $cliente = $request->user()->cliente;
        $fechas = SesionEntrenamiento::where('cliente_id', $cliente->id)->whereNotNull('finalizada_en')->pluck('fecha')->map(fn ($fecha) => Carbon::parse($fecha)->toDateString())->unique()->sort()->values();
        $racha = 0;
        if ($fechas->isNotEmpty()) { $fecha = Carbon::parse($fechas->last()); while ($fechas->contains($fecha->toDateString())) { $racha++; $fecha->subDay(); } }
        $records = RegistroSerie::whereHas('registroEjercicio.sesion', fn ($q) => $q->where('cliente_id', $cliente->id))->with('registroEjercicio.rutinaEjercicio.ejercicio')->get()->filter(fn ($serie) => $serie->peso !== null)->groupBy(fn ($serie) => $serie->registroEjercicio->rutinaEjercicio->ejercicio_id)->map(fn ($grupo) => $grupo->sortByDesc('peso')->first())->values();
        return response()->json(['fechas_entrenadas' => $fechas, 'racha_actual' => $racha, 'records' => $records]);
    }
}
