<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\NotaEntrenador;
use App\Models\SesionEntrenamiento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EntrenadorController extends Controller
{
    public function clientes(Request $request): JsonResponse
    {
        return response()->json($request->user()->clientesAsignados()->with(['membresias' => fn ($q) => $q->latest('fecha_fin')->limit(1)])->orderBy('nombre')->paginate(15));
    }

    public function show(Request $request, Cliente $cliente): JsonResponse
    {
        $this->verificarAsignacion($request, $cliente);
        $cliente->load(['rutinas.dias.ejercicios.ejercicio', 'objetivo', 'progresos', 'notasEntrenador.entrenador']);
        $sesiones = SesionEntrenamiento::where('cliente_id', $cliente->id)->with('dia.rutina')->whereNotNull('finalizada_en')->latest('fecha')->limit(10)->get();
        return response()->json(compact('cliente', 'sesiones'));
    }

    public function guardarNota(Request $request, Cliente $cliente): JsonResponse
    {
        $this->verificarAsignacion($request, $cliente);
        $datos = $request->validate(['contenido' => ['required', 'string', 'max:2000']]);
        $nota = NotaEntrenador::create(['cliente_id' => $cliente->id, 'entrenador_id' => $request->user()->id, 'contenido' => $datos['contenido']]);
        return response()->json(['message' => 'Nota guardada.', 'nota' => $nota], 201);
    }

    private function verificarAsignacion(Request $request, Cliente $cliente): void
    {
        abort_unless($request->user()->clientesAsignados()->whereKey($cliente->id)->exists(), 403);
    }
}
