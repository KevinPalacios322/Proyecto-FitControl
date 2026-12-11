<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pago\StorePagoRequest;
use App\Models\Membresia;
use App\Models\MetodoPago;
use App\Models\Pago;
use App\Services\PagoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PagoController extends Controller
{
    public function index(): View
    {
        return view('pagos.index', ['pagos' => Pago::with(['membresia.cliente', 'metodoPago', 'estadoPago'])->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('pagos.create', ['membresias' => Membresia::with('cliente')->whereDoesntHave('pagos')->get(), 'metodos' => MetodoPago::where('activo', true)->get()]);
    }

    public function store(StorePagoRequest $r, PagoService $s): RedirectResponse
    {
        $s->crear($r->validated());

        return redirect()->route('pagos.index')->with('success', 'Pago pendiente creado.');
    }

    public function confirmar(Pago $pago, PagoService $s): RedirectResponse
    {
        $s->confirmar($pago);

        return back()->with('success', 'Pago confirmado y recibo generado.');
    }
}
