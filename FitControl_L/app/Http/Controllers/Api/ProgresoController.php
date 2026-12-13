<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ObjetivoCliente;
use App\Models\ProgresoCliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgresoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $cliente = $request->user()->cliente;
        return response()->json(['objetivo' => $cliente->objetivo, 'progresos' => $cliente->progresos()->latest('fecha')->paginate(10), 'grafica' => $cliente->progresos()->orderBy('fecha')->get(['fecha', 'peso'])]);
    }

    public function guardarObjetivo(Request $request): JsonResponse
    {
        $datos = $request->validate(['tipo' => ['required', 'in:perder_peso,ganar_masa,mantener'], 'peso_meta' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'fecha_meta' => ['nullable', 'date', 'after_or_equal:today'], 'notas' => ['nullable', 'string', 'max:1000']]);
        $objetivo = ObjetivoCliente::updateOrCreate(['cliente_id' => $request->user()->cliente->id], $datos);
        return response()->json(['message' => 'Objetivo actualizado.', 'objetivo' => $objetivo]);
    }

    public function guardarRegistro(Request $request): JsonResponse
    {
        $datos = $request->validate(['fecha' => ['required', 'date', 'before_or_equal:today'], 'peso' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'cintura' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'pecho' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'brazo' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'pierna' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'observaciones' => ['nullable', 'string', 'max:1000']]);
        $progreso = ProgresoCliente::updateOrCreate(['cliente_id' => $request->user()->cliente->id, 'fecha' => $datos['fecha']], $datos);
        return response()->json(['message' => 'Progreso guardado.', 'progreso' => $progreso], 201);
    }
}
