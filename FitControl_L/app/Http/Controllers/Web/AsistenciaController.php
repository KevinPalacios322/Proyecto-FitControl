<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asistencia\StoreAsistenciaRequest;
use App\Models\Asistencia;
use App\Models\Cliente;
use App\Models\EstadoPago;
use App\Models\Membresia;
use App\Services\AsistenciaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    public function index(): View
    {
        $membresias = Membresia::with('cliente')->whereHas('estadoMembresia', fn ($estado) => $estado->where('permite_acceso', true))->whereDate('fecha_inicio', '<=', today())->whereDate('fecha_fin', '>=', today())->whereHas('pagos.estadoPago', fn ($estado) => $estado->where('codigo', EstadoPago::CONFIRMADO))->get();

        return view('asistencias.index', ['asistencias' => Asistencia::with('cliente')->latest('fecha_entrada')->paginate(15), 'clientes' => Cliente::orderBy('nombre')->get(), 'membresias' => $membresias]);
    }

    public function store(StoreAsistenciaRequest $request, AsistenciaService $service): RedirectResponse
    {
        $service->crear($request->validated());

        return back()->with('success', 'Entrada registrada.');
    }

    public function salida(Asistencia $asistencia, AsistenciaService $service): RedirectResponse
    {
        $service->salida($asistencia);

        return back()->with('success', 'Salida registrada.');
    }
}
