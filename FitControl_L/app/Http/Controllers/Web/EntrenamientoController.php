<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\RutinaDia;
use App\Models\RegistroSerie;
use App\Models\SesionEntrenamiento;
use App\Services\RutinaService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EntrenamientoController extends Controller
{
    public function index(): View
    {
        $cliente = auth()->user()->cliente;
        $rutinas = $cliente->rutinas()->with('dias.ejercicios')->get();
        return view('entrenamientos.index', compact('rutinas'));
    }

    public function actividad(): View
    {
        $cliente = auth()->user()->cliente;
        $fechas = SesionEntrenamiento::where('cliente_id', $cliente->id)->whereNotNull('finalizada_en')->pluck('fecha')->map(fn ($fecha) => Carbon::parse($fecha)->toDateString())->unique()->sort()->values();
        $racha = 0;
        if ($fechas->isNotEmpty()) {
            $fecha = Carbon::parse($fechas->last());
            while ($fechas->contains($fecha->toDateString())) { $racha++; $fecha->subDay(); }
        }
        $inicio = now()->startOfMonth();
        $fin = now()->endOfMonth();
        $dias = collect(range(1, $fin->day))->map(fn ($numero) => $inicio->copy()->day($numero));
        $series = RegistroSerie::whereHas('registroEjercicio.sesion', fn ($q) => $q->where('cliente_id', $cliente->id))->with('registroEjercicio.rutinaEjercicio.ejercicio')->get();
        $records = $series->filter(fn ($serie) => $serie->peso !== null)->groupBy(fn ($serie) => $serie->registroEjercicio->rutinaEjercicio->ejercicio_id)->map(fn ($grupo) => $grupo->sortByDesc('peso')->first());
        return view('entrenamientos.actividad', compact('fechas', 'racha', 'dias', 'records'));
    }

    public function historial(): View
    {
        $sesiones = SesionEntrenamiento::where('cliente_id', auth()->user()->cliente->id)->with(['dia.rutina', 'registrosEjercicio.rutinaEjercicio.ejercicio', 'registrosEjercicio.series'])->whereNotNull('finalizada_en')->latest('fecha')->paginate(10);
        return view('entrenamientos.historial', compact('sesiones'));
    }

    public function show(RutinaDia $dia): View
    {
        $dia->load('rutina.cliente', 'ejercicios.ejercicio');
        abort_unless(auth()->user()->cliente?->id === $dia->rutina->cliente_id, 403);
        return view('entrenamientos.show', compact('dia'));
    }

    public function store(Request $request, RutinaDia $dia, RutinaService $service): RedirectResponse
    {
        $dia->load('rutina', 'ejercicios');
        $datos = $request->validate(['series' => ['required', 'array'], 'series.*' => ['array'], 'series.*.*.peso' => ['nullable', 'numeric', 'min:0', 'max:9999.99'], 'series.*.*.repeticiones' => ['required', 'integer', 'min:0', 'max:1000'], 'series.*.*.descanso_segundos' => ['nullable', 'integer', 'min:0', 'max:3600']]);
        $esperados = $dia->ejercicios->pluck('id')->map(fn ($id) => (string) $id)->all();
        abort_unless(empty(array_diff(array_keys($datos['series']), $esperados)), 422);
        $service->registrar($request->user(), $dia, $datos['series']);
        return redirect()->route('rutinas.index')->with('success', 'Entrenamiento registrado correctamente.');
    }
}
