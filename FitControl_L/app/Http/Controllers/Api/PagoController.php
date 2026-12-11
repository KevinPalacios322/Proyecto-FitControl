<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pago\StorePagoRequest;
use App\Models\Pago;
use App\Services\PagoService;
use Illuminate\Http\JsonResponse;

class PagoController extends Controller
{
    public function store(StorePagoRequest $r, PagoService $s): JsonResponse
    {
        return response()->json($s->crear($r->validated())->load(['membresia', 'metodoPago', 'estadoPago']), 201);
    }

    public function confirmar(Pago $pago, PagoService $s): JsonResponse
    {
        return response()->json($s->confirmar($pago)->load(['membresia', 'metodoPago', 'estadoPago']));
    }
}
