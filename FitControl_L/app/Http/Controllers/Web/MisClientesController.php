<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\NotaEntrenador;
use App\Models\SesionEntrenamiento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MisClientesController extends Controller
{
    public function index(Request $request): View
    {
        $clientes = $request->user()->clientesAsignados()->with(['membresias' => fn ($query) => $query->latest('fecha_fin')->limit(1)])->orderBy('nombre')->paginate(15);
        return view('entrenador.clientes.index', compact('clientes'));
    }

    public function show(Request $request, Cliente $cliente): View
    {
        $this->verificarAsignacion($request, $cliente);
        $cliente->load(['rutinas.dias.ejercicios.ejercicio', 'objetivo', 'progresos', 'notasEntrenador.entrenador']);
        $sesiones = SesionEntrenamiento::where('cliente_id', $cliente->id)->with('dia.rutina')->whereNotNull('finalizada_en')->latest('fecha')->limit(10)->get();
        return view('entrenador.clientes.show', compact('cliente', 'sesiones'));
    }

    public function guardarNota(Request $request, Cliente $cliente): RedirectResponse
    {
        $this->verificarAsignacion($request, $cliente);
        $datos = $request->validate(['contenido' => ['required', 'string', 'max:2000']]);
        (new NotaEntrenador(['cliente_id' => $cliente->id, 'entrenador_id' => $request->user()->id, 'contenido' => $datos['contenido']]))->save();
        return back()->with('success', 'Nota guardada para el cliente.');
    }

    private function verificarAsignacion(Request $request, Cliente $cliente): void
    {
        abort_unless($request->user()->clientesAsignados()->whereKey($cliente->id)->exists(), 403);
    }
}
