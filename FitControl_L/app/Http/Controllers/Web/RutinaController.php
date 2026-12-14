<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Ejercicio;
use App\Models\GrupoMuscular;
use App\Models\Rol;
use App\Models\Rutina;
use App\Models\RutinaDia;
use App\Services\RutinaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RutinaController extends Controller
{
    public function index(): View
    {
        $usuario = auth()->user();
        $rutinas = Rutina::with('cliente')->when($usuario->tieneRol(Rol::CLIENTE), fn ($q) => $q->where('cliente_id', $usuario->cliente->id))->when($usuario->tieneRol(Rol::ENTRENADOR), fn ($q) => $q->whereHas('cliente.entrenadores', fn ($r) => $r->whereKey($usuario->id)))->latest()->paginate(15);
        return view('rutinas.index', compact('rutinas'));
    }

    public function create(Request $request): View
    {
        $clientes = $this->clientesDisponibles();
        $clienteSeleccionado = $request->filled('cliente_id') ? $clientes->firstWhere('id', (int) $request->cliente_id) : ($clientes->count() === 1 ? $clientes->first() : null);
        abort_if($request->filled('cliente_id') && ! $clienteSeleccionado, 403);

        return view('rutinas.create', compact('clientes', 'clienteSeleccionado'));
    }

    public function store(Request $request, RutinaService $service): RedirectResponse
    {
        $datos = $request->validate(['cliente_id' => ['required', 'integer', 'exists:clientes,id'], 'nombre' => ['required', 'string', 'max:100'], 'descripcion' => ['nullable', 'string', 'max:1000']]);
        $rutina = $service->crear($request->user(), $datos);
        return redirect()->route('rutinas.show', $rutina)->with('success', 'Rutina creada. Agrega ejercicios a cada día.');
    }

    public function show(Rutina $rutina, RutinaService $service): View
    {
        $rutina->load('cliente', 'dias.ejercicios.ejercicio');
        abort_unless($service->puedeGestionar(auth()->user(), $rutina->cliente), 403);
        $puedeDefinirParametros = ! auth()->user()->tieneRol(Rol::CLIENTE) || $rutina->cliente->entrenadores()->exists();
        return view('rutinas.show', ['rutina' => $rutina, 'ejercicios' => Ejercicio::with('grupoMuscular')->whereHas('estadoEjercicio', fn ($q) => $q->where('codigo', 'activo'))->orderBy('nombre')->get(), 'grupos' => GrupoMuscular::where('activo', true)->orderBy('nombre')->get(), 'puedeDefinirParametros' => $puedeDefinirParametros]);
    }

    public function destroy(Rutina $rutina, RutinaService $service): RedirectResponse
    {
        $service->eliminar(request()->user(), $rutina);
        return redirect()->route('rutinas.index')->with('success', 'Rutina eliminada. Ya puedes crear otra.');
    }

    public function agregarEjercicio(Request $request, Rutina $rutina, RutinaDia $dia, RutinaService $service): RedirectResponse
    {
        abort_unless($dia->rutina_id === $rutina->id, 404);
        $sinEntrenador = $request->user()->tieneRol(Rol::CLIENTE) && ! $rutina->cliente->entrenadores()->exists();
        $datos = $request->validate(['ejercicio_ids' => ['required', 'array', 'min:1', 'max:20'], 'ejercicio_ids.*' => ['integer', 'distinct', 'exists:ejercicios,id'], 'series_objetivo' => [$sinEntrenador ? 'nullable' : 'required', 'integer', 'min:1', 'max:20'], 'repeticiones_objetivo' => [$sinEntrenador ? 'nullable' : 'required', 'string', 'max:30'], 'descanso_segundos' => [$sinEntrenador ? 'nullable' : 'required', 'integer', 'min:0', 'max:3600'], 'notas' => ['nullable', 'string', 'max:1000']]);
        if ($sinEntrenador) $datos += ['series_objetivo' => 0, 'repeticiones_objetivo' => '', 'descanso_segundos' => 0, 'parametros_definidos' => false];
        else $datos['parametros_definidos'] = true;
        foreach ($datos['ejercicio_ids'] as $ejercicioId) $service->agregarEjercicio($request->user(), $dia, $datos + ['ejercicio_id' => $ejercicioId]);
        return redirect()->to(route('rutinas.show', $rutina).'#d'.$dia->id)->with('success', 'Ejercicios agregados al día.');
    }

    private function clientesDisponibles()
    {
        $usuario = auth()->user();
        if ($usuario->tieneRol(Rol::CLIENTE)) return Cliente::whereKey($usuario->cliente->id)->get();
        if ($usuario->tieneRol(Rol::ENTRENADOR)) return $usuario->clientesAsignados()->orderBy('nombre')->get();
        return Cliente::orderBy('nombre')->get();
    }
}
