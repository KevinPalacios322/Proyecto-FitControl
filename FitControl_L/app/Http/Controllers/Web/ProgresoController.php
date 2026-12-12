<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ObjetivoCliente;
use App\Models\ProgresoCliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgresoController extends Controller
{
    public function index(Request $request): View
    {
        $cliente = $request->user()->cliente;
        return view('progreso.index', ['objetivo' => $cliente->objetivo, 'progresos' => $cliente->progresos()->paginate(10), 'grafica' => $cliente->progresos()->orderBy('fecha')->get(['fecha', 'peso'])]);
    }

    public function guardarObjetivo(Request $request): RedirectResponse
    {
        $datos = $request->validate(['tipo' => ['required', 'in:perder_peso,ganar_masa,mantener'], 'peso_meta' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'fecha_meta' => ['nullable', 'date', 'after_or_equal:today'], 'notas' => ['nullable', 'string', 'max:1000']]);
        ObjetivoCliente::updateOrCreate(['cliente_id' => $request->user()->cliente->id], $datos);
        return back()->with('success', 'Objetivo actualizado.');
    }

    public function guardarRegistro(Request $request): RedirectResponse
    {
        $datos = $request->validate(['fecha' => ['required', 'date', 'before_or_equal:today'], 'peso' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'cintura' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'pecho' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'brazo' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'pierna' => ['nullable', 'numeric', 'min:1', 'max:999.99'], 'observaciones' => ['nullable', 'string', 'max:1000']]);
        ProgresoCliente::updateOrCreate(['cliente_id' => $request->user()->cliente->id, 'fecha' => $datos['fecha']], $datos);
        return back()->with('success', 'Progreso guardado.');
    }
}
