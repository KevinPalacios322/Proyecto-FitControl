<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EstadoPago;
use App\Models\Membresia;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AsignacionEntrenadorController extends Controller
{
    public function index(): JsonResponse
    {
        $membresias = Membresia::with(['cliente.entrenadores', 'tipoMembresia', 'estadoMembresia'])->whereHas('tipoMembresia', fn ($q) => $q->where('incluye_entrenador', true))->whereHas('estadoMembresia', fn ($q) => $q->where('permite_acceso', true))->whereHas('pagos.estadoPago', fn ($q) => $q->where('codigo', EstadoPago::CONFIRMADO))->get();
        $entrenadores = User::whereHas('rol', fn ($q) => $q->where('codigo', Rol::ENTRENADOR))->withCount('clientesAsignados')->orderBy('name')->get();
        return response()->json(compact('membresias', 'entrenadores'));
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate(['membresia_id' => ['required', 'exists:membresias,id'], 'entrenador_id' => ['required', 'exists:users,id']]);
        $membresia = Membresia::with(['cliente', 'tipoMembresia', 'estadoMembresia'])->findOrFail($datos['membresia_id']);
        abort_unless($membresia->tipoMembresia->incluye_entrenador && $membresia->estadoMembresia->permite_acceso && $membresia->pagos()->whereHas('estadoPago', fn ($q) => $q->where('codigo', EstadoPago::CONFIRMADO))->exists(), 422, 'La membresia no permite asignacion de entrenador.');
        $entrenador = User::findOrFail($datos['entrenador_id']);
        abort_unless($entrenador->tieneRol(Rol::ENTRENADOR), 422, 'El usuario indicado no es entrenador.');
        if ($entrenador->clientesAsignados()->count() >= 30 && ! $entrenador->clientesAsignados()->whereKey($membresia->cliente_id)->exists()) abort(422, 'El entrenador alcanzo el limite de 30 clientes.');
        $membresia->cliente->entrenadores()->syncWithoutDetaching([$entrenador->id]);
        return response()->json(['message' => 'Entrenador asignado correctamente.']);
    }
}
