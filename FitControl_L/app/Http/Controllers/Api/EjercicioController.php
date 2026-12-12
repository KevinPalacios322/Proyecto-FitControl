<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ejercicio\IndexEjercicioRequest;
use App\Http\Requests\Ejercicio\StoreEjercicioRequest;
use App\Http\Requests\Ejercicio\UpdateEjercicioRequest;
use App\Models\Ejercicio;
use App\Queries\EjercicioQuery;
use App\Services\EjercicioService;
use Illuminate\Http\JsonResponse;

class EjercicioController extends Controller
{
    public function index(IndexEjercicioRequest $request, EjercicioQuery $query): JsonResponse
    {
        return response()->json($query->paginar($request->validated()));
    }

    public function store(StoreEjercicioRequest $request, EjercicioService $service): JsonResponse
    {
        return response()->json($this->cargar($service->crear($request->validated())), 201);
    }

    public function show(Ejercicio $ejercicio): JsonResponse
    {
        return response()->json($this->cargar($ejercicio));
    }

    public function update(UpdateEjercicioRequest $request, Ejercicio $ejercicio, EjercicioService $service): JsonResponse
    {
        return response()->json($this->cargar($service->actualizar($ejercicio, $request->validated())));
    }

    public function destroy(Ejercicio $ejercicio, EjercicioService $service): JsonResponse
    {
        $service->eliminar($ejercicio);

        return response()->json(null, 204);
    }

    public function papelera(): JsonResponse
    {
        return response()->json(Ejercicio::onlyTrashed()->with(['grupoMuscular', 'estadoEjercicio', 'equipamientos'])->orderBy('nombre')->paginate(15)->withQueryString());
    }

    public function restaurar(int $id, EjercicioService $service): JsonResponse
    {
        return response()->json($this->cargar($service->restaurar($id)));
    }

    private function cargar(Ejercicio $ejercicio): Ejercicio
    {
        return $ejercicio->load(['grupoMuscular', 'estadoEjercicio', 'equipamientos', 'creador']);
    }
}
