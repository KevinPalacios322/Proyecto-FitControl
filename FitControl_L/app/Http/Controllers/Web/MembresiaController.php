<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Membresia\IndexMembresiaRequest;
use App\Http\Requests\Membresia\StoreMembresiaRequest;
use App\Http\Requests\Membresia\UpdateMembresiaRequest;
use App\Models\Cliente;
use App\Models\EstadoMembresia;
use App\Models\TipoMembresia;
use App\Models\Membresia;
use App\Queries\MembresiaQuery;
use App\Services\MembresiaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MembresiaController extends Controller
{
    public function index(IndexMembresiaRequest $r, MembresiaQuery $q): View
    {
        return view('membresias.index', ['membresias' => $q->paginar($r->validated()), 'tipos' => TipoMembresia::where('activo', true)->orderBy('precio_base')->get()]);
    }

    public function tipo(TipoMembresia $tipo): View
    {
        $membresias = $tipo->membresias()->with(['cliente', 'estadoMembresia'])->latest('fecha_fin')->paginate(15);
        return view('membresias.tipo', compact('tipo', 'membresias'));
    }

    public function create(): View
    {
        $clientes = Cliente::whereHas('usuario', fn ($usuario) => $usuario->whereNotNull('email_verified_at'))
            ->whereDoesntHave('membresias', fn ($query) => $query->whereDate('fecha_fin', '>=', today())->whereHas('estadoMembresia', fn ($estado) => $estado->whereIn('codigo', [EstadoMembresia::PENDIENTE, EstadoMembresia::ACTIVA])))
            ->orderBy('nombre')->get();
        $renovacion = request('cliente_id') ? Membresia::where('cliente_id', request('cliente_id'))->latest('fecha_fin')->first() : null;

        return view('membresias.create', ['clientes' => $clientes, 'tipos' => TipoMembresia::where('activo', true)->orderBy('nombre')->get(), 'renovacion' => $renovacion]);
    }

    public function createParaCliente(Cliente $cliente): View|RedirectResponse
    {
        $cliente->load('usuario');
        if (! $cliente->usuario?->hasVerifiedEmail()) {
            return redirect()->route('clientes.show', $cliente)->with('error', 'No se puede crear la membresía: el cliente debe verificar su correo primero.');
        }

        return view('membresias.create', ['clientes' => collect([$cliente]), 'clienteSeleccionado' => $cliente, 'tipos' => TipoMembresia::where('activo', true)->orderBy('nombre')->get(), 'renovacion' => $cliente->membresias()->latest('fecha_fin')->first()]);
    }

    public function storeParaCliente(StoreMembresiaRequest $r, Cliente $cliente, MembresiaService $s): RedirectResponse
    {
        $datos = $r->validated();
        $datos['cliente_id'] = $cliente->id;
        $s->crear($datos);

        return redirect()->route('pagos.create')->with('success', 'Membresía creada para '.$cliente->nombre.'. Continúa con el pago para activarla.');
    }

    public function store(StoreMembresiaRequest $r, MembresiaService $s): RedirectResponse
    {
        $s->crear($r->validated());

        return redirect()->route('membresias.index')->with('success', 'Membresía creada correctamente.');
    }

    public function edit(Membresia $membresia): View|RedirectResponse
    {
        if (! $this->puedeEditar($membresia)) return redirect()->route('membresias.index')->with('error', 'Solo se pueden editar membresías pendientes que aún no tienen pago.');

        return view('membresias.edit', ['membresia' => $membresia->load('cliente'), 'tipos' => TipoMembresia::where('activo', true)->orderBy('nombre')->get()]);
    }

    public function update(UpdateMembresiaRequest $request, Membresia $membresia, MembresiaService $service): RedirectResponse
    {
        if (! $this->puedeEditar($membresia)) return redirect()->route('membresias.index')->with('error', 'La membresía ya no puede modificarse porque tiene un pago o ya fue activada.');
        $service->actualizar($membresia, $request->validated());

        return redirect()->route('pagos.create')->with('success', 'Membresía actualizada. Revisa el cobro antes de procesarlo.');
    }

    private function puedeEditar(Membresia $membresia): bool
    {
        return $membresia->estadoMembresia()->where('codigo', EstadoMembresia::PENDIENTE)->exists() && ! $membresia->pagos()->exists();
    }
}
