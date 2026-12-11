<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Membresia\IndexMembresiaRequest;
use App\Http\Requests\Membresia\StoreMembresiaRequest;
use App\Http\Requests\Membresia\UpdateMembresiaRequest;
use App\Models\Membresia;
use App\Queries\MembresiaQuery;
use App\Services\MembresiaService;
use Illuminate\Http\JsonResponse;

class MembresiaController extends Controller
{
    public function index(IndexMembresiaRequest $r, MembresiaQuery $q): JsonResponse
    {
        return response()->json($q->paginar($r->validated()));
    }

    public function store(StoreMembresiaRequest $r, MembresiaService $s): JsonResponse
    {
        return response()->json($s->crear($r->validated())->load(['cliente', 'tipoMembresia', 'estadoMembresia']), 201);
    }

    public function update(UpdateMembresiaRequest $r, Membresia $membresia, MembresiaService $s): JsonResponse
    {
        return response()->json($s->actualizar($membresia, $r->validated())->load(['cliente', 'tipoMembresia', 'estadoMembresia']));
    }

    public function show(Membresia $membresia): JsonResponse
    {
        return response()->json($membresia->load(['cliente', 'tipoMembresia', 'estadoMembresia']));
    }

    public function destroy(Membresia $membresia, MembresiaService $s): JsonResponse
    {
        $s->eliminar($membresia);

        return response()->json(null, 204);
    }

    public function papelera(): JsonResponse
    {
        return response()->json(Membresia::onlyTrashed()->with(['cliente', 'tipoMembresia', 'estadoMembresia'])->paginate(15)->withQueryString());
    }

    public function restaurar(int $id, MembresiaService $s): JsonResponse
    {
        return response()->json($s->restaurar($id)->load(['cliente', 'tipoMembresia', 'estadoMembresia']));
    }
}
