<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asistencia\StoreAsistenciaRequest;
use App\Models\Asistencia;
use App\Services\AsistenciaService;
use Illuminate\Http\JsonResponse;

class AsistenciaController extends Controller
{
    public function store(StoreAsistenciaRequest $r, AsistenciaService $s): JsonResponse
    {
        return response()->json($s->crear($r->validated())->load(['cliente', 'membresia']), 201);
    }

    public function salida(Asistencia $asistencia, AsistenciaService $s): JsonResponse
    {
        return response()->json($s->salida($asistencia));
    }
}
