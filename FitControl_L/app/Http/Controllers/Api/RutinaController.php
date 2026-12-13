<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ejercicio;
use App\Models\Rol;
use App\Models\Rutina;
use App\Models\RutinaDia;
use App\Services\RutinaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RutinaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $usuario = $request->user();
        $rutinas = Rutina::with(['cliente', 'dias.ejercicios.ejercicio'])
            ->when($usuario->tieneRol(Rol::CLIENTE), fn ($q) => $q->where('cliente_id', $usuario->cliente?->id))
            ->when($usuario->tieneRol(Rol::ENTRENADOR), fn ($q) => $q->whereHas('cliente.entrenadores', fn ($r) => $r->whereKey($usuario->id)))
            ->latest()->paginate(15);

        return response()->json($rutinas);
    }

    public function store(Request $request, RutinaService $service): JsonResponse
    {
        $datos = $request->validate(['cliente_id' => ['required', 'integer', 'exists:clientes,id'], 'nombre' => ['required', 'string', 'max:100'], 'descripcion' => ['nullable', 'string', 'max:1000']]);
        $rutina = $service->crear($request->user(), $datos)->load('dias');

        return response()->json(['message' => 'Rutina creada.', 'rutina' => $rutina], 201);
    }

    public function show(Request $request, Rutina $rutina, RutinaService $service): JsonResponse
    {
        $rutina->load('cliente', 'dias.ejercicios.ejercicio');
        abort_unless($service->puedeGestionar($request->user(), $rutina->cliente), 403);

        return response()->json(['rutina' => $rutina, 'ejercicios_disponibles' => Ejercicio::orderBy('nombre')->get()]);
    }

    public function destroy(Request $request, Rutina $rutina, RutinaService $service): JsonResponse
    {
        $service->eliminar($request->user(), $rutina);

        return response()->json(null, 204);
    }

    public function agregarEjercicio(Request $request, Rutina $rutina, RutinaDia $dia, RutinaService $service): JsonResponse
    {
        abort_unless($dia->rutina_id === $rutina->id, 404);
        $datos = $request->validate(['ejercicio_id' => ['required', 'integer', 'exists:ejercicios,id'], 'series_objetivo' => ['required', 'integer', 'min:1', 'max:20'], 'repeticiones_objetivo' => ['required', 'string', 'max:30'], 'descanso_segundos' => ['required', 'integer', 'min:0', 'max:3600'], 'notas' => ['nullable', 'string', 'max:1000']]);
        $registro = $service->agregarEjercicio($request->user(), $dia, $datos)->load('ejercicio');

        return response()->json(['message' => 'Ejercicio agregado.', 'ejercicio_programado' => $registro], 201);
    }
}
