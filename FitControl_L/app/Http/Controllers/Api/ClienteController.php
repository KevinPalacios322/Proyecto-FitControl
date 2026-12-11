<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cliente\IndexClienteRequest;
use App\Http\Requests\Cliente\StoreClienteRequest;
use App\Http\Requests\Cliente\UpdateClienteRequest;
use App\Models\Cliente;
use App\Queries\ClienteQuery;
use App\Services\ClienteService;
use Illuminate\Http\JsonResponse;

class ClienteController extends Controller
{
    public function index(IndexClienteRequest $request, ClienteQuery $query): JsonResponse
    {
        return response()->json($query->paginar($request->validated()));
    }

    public function store(StoreClienteRequest $request, ClienteService $service): JsonResponse
    {
        $cliente = $service->crear($request->validated());

        return response()->json($cliente->load('estadoCliente'), 201);
    }

    public function show(Cliente $cliente): JsonResponse
    {
        return response()->json($cliente->load('estadoCliente'));
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente, ClienteService $service): JsonResponse
    {
        return response()->json($service->actualizar($cliente, $request->validated())->load('estadoCliente'));
    }

    public function destroy(Cliente $cliente, ClienteService $service): JsonResponse
    {
        $service->eliminar($cliente);

        return response()->json(null, 204);
    }

    public function papelera(): JsonResponse
    {
        return response()->json(Cliente::onlyTrashed()->with('estadoCliente')->paginate(15)->withQueryString());
    }

    public function restaurar(int $id, ClienteService $service): JsonResponse
    {
        return response()->json($service->restaurar($id)->load('estadoCliente'));
    }
}
