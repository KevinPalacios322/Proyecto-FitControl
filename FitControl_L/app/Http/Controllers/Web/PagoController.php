<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pago\StorePagoRequest;
use App\Models\Membresia;
use App\Models\MetodoPago;
use App\Models\Pago;
use Illuminate\Http\Request;
use App\Services\PagoService;
use App\Services\ReciboService;
use App\Models\Rol;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PagoController extends Controller
{
    public function index(Request $request): View
    {
        $pagos = Pago::with(['membresia.cliente', 'metodoPago', 'estadoPago'])->when($request->filled('q'), fn ($query) => $query->whereHas('membresia.cliente', fn ($cliente) => $cliente->where('nombre', 'like', '%'.$request->q.'%')->orWhere('apellido', 'like', '%'.$request->q.'%')->orWhere('numero_socio', 'like', '%'.$request->q.'%')))->latest()->paginate(5)->withQueryString();
        $porEstado = Pago::with('estadoPago')->get()->groupBy(fn ($pago) => $pago->estadoPago->nombre)->map->count();
        $confirmadosMes = Pago::whereHas('estadoPago', fn ($estado) => $estado->where('codigo', 'confirmado'))->whereMonth('fecha_pago', now()->month)->whereYear('fecha_pago', now()->year)->sum('monto');
        return view('pagos.index', compact('pagos', 'porEstado', 'confirmadosMes'));
    }

    public function create(): View
    {
        return view('pagos.create', ['membresias' => Membresia::with(['cliente.tarjeta', 'tipoMembresia'])->whereDoesntHave('pagos')->get(), 'metodoTarjeta' => MetodoPago::where('codigo', 'tarjeta')->where('activo', true)->firstOrFail()]);
    }

    public function store(StorePagoRequest $r, PagoService $s): RedirectResponse
    {
        $pago = $s->crear($r->validated());

        return redirect()->route('clientes.show', $pago->membresia->cliente_id)->with('success', 'Pago con tarjeta confirmado. La membresía fue activada y el recibo se envió al correo.');
    }

    public function confirmar(Pago $pago, PagoService $s): RedirectResponse
    {
        $s->confirmar($pago);

        return back()->with('success', 'Pago confirmado y recibo generado.');
    }

    public function anular(Request $request, Pago $pago, PagoService $service): RedirectResponse
    {
        $datos = $request->validate(['motivo_anulacion' => ['required', 'string', 'min:5', 'max:500']]);
        $service->anular($pago, $datos['motivo_anulacion']);

        return back()->with('success', 'Pago anulado. La membresia volvio a pendiente de pago.');
    }

    public function recibo(Request $request, Pago $pago, ReciboService $recibos)
    {
        $pago->load('membresia.cliente');
        $permitido = $request->user()->tieneRol(Rol::ADMIN, Rol::RECEPCIONISTA) || $request->user()->cliente?->id === $pago->membresia->cliente_id;
        abort_unless($permitido && $pago->numero_recibo, 403);
        return $recibos->pdf($pago)->download('recibo-'.$pago->numero_recibo.'.pdf');
    }
}
