<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\EstadoPago;
use App\Models\Membresia;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsignacionEntrenadorController extends Controller
{
    public function index(): View
    {
        $membresias = Membresia::with(['cliente.entrenadores', 'tipoMembresia', 'estadoMembresia'])->whereHas('tipoMembresia', fn ($q) => $q->where('incluye_entrenador', true))->whereHas('estadoMembresia', fn ($q) => $q->where('permite_acceso', true))->whereHas('pagos.estadoPago', fn ($q) => $q->where('codigo', EstadoPago::CONFIRMADO))->get();
        $entrenadores = User::whereHas('rol', fn ($q) => $q->where('codigo', Rol::ENTRENADOR))->withCount('clientesAsignados')->orderBy('name')->get();
        return view('asignaciones.index', compact('membresias', 'entrenadores'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate(['membresia_id' => ['required', 'exists:membresias,id'], 'entrenador_id' => ['required', 'exists:users,id']]);
        $membresia = Membresia::with(['cliente', 'tipoMembresia', 'estadoMembresia'])->findOrFail($datos['membresia_id']);
        abort_unless($membresia->tipoMembresia->incluye_entrenador && $membresia->estadoMembresia->permite_acceso && $membresia->pagos()->whereHas('estadoPago', fn ($q) => $q->where('codigo', EstadoPago::CONFIRMADO))->exists(), 422);
        $entrenador = User::findOrFail($datos['entrenador_id']);
        abort_unless($entrenador->tieneRol(Rol::ENTRENADOR), 422);
        if ($entrenador->clientesAsignados()->count() >= 30 && ! $entrenador->clientesAsignados()->whereKey($membresia->cliente_id)->exists()) abort(422, 'El entrenador alcanzó el límite de 30 clientes.');
        $membresia->cliente->entrenadores()->syncWithoutDetaching([$entrenador->id]);
        return back()->with('success', 'Entrenador asignado correctamente.');
    }
}
