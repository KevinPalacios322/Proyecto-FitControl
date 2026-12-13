<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cliente\IndexClienteRequest;
use App\Http\Requests\Cliente\StoreClienteRequest;
use App\Http\Requests\Cliente\UpdateClienteRequest;
use App\Models\Cliente;
use App\Models\EstadoMembresia;
use App\Models\Pago;
use App\Queries\ClienteQuery;
use App\Services\ClienteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(IndexClienteRequest $request, ClienteQuery $query): View
    {
        $datos = ['clientes' => $query->paginar($request->validated())];

        if ($request->ajax()) {
            return view('clientes._tabla', $datos);
        }

        return view('clientes.index', $datos);
    }

    public function create(): View
    {
        return view('clientes.create');
    }

    public function store(StoreClienteRequest $request, ClienteService $service): RedirectResponse
    {
        $cliente = $service->crear($request->validated());

        return redirect()->route('clientes.show', $cliente)->with('success', 'Cliente creado correctamente.');
    }

    public function show(Cliente $cliente): View
    {
        $cliente->load('usuario');
        $cliente->loadExists(['membresias as tiene_membresia_vigente' => fn ($query) => $query->whereDate('fecha_fin', '>=', today())->whereHas('estadoMembresia', fn ($estado) => $estado->whereIn('codigo', [EstadoMembresia::PENDIENTE, EstadoMembresia::ACTIVA]))]);

        $ultimaMembresia = $cliente->membresias()->with(['tipoMembresia', 'estadoMembresia'])->latest('fecha_fin')->first();
        $pagos = Pago::with(['membresia', 'metodoPago', 'estadoPago'])->whereHas('membresia', fn ($membresia) => $membresia->where('cliente_id', $cliente->id))->latest()->get();

        return view('clientes.show', compact('cliente', 'ultimaMembresia', 'pagos'));
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', ['cliente' => $cliente->load('usuario')]);
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente, ClienteService $service): RedirectResponse
    {
        $service->actualizar($cliente, $request->validated());

        return redirect()->route('clientes.show', $cliente)->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente, ClienteService $service): RedirectResponse
    {
        $service->eliminar($cliente);

        return redirect()->route('clientes.index')->with('success', 'Cliente enviado a la papelera.');
    }

    public function reenviarVerificacion(Cliente $cliente): RedirectResponse
    {
        $usuario = $cliente->usuario;
        if (! $usuario || $usuario->hasVerifiedEmail()) return back()->with('success', 'Este cliente ya tiene el correo verificado.');
        $usuario->sendEmailVerificationNotification();

        return back()->with('success', 'Correo de verificacion reenviado a '.$cliente->correo.'.');
    }

    public function papelera(): View
    {
        return view('clientes.papelera', ['clientes' => Cliente::onlyTrashed()->paginate(15)]);
    }

    public function restaurar(int $id, ClienteService $service): RedirectResponse
    {
        $service->restaurar($id);

        return back()->with('success', 'Cliente restaurado correctamente.');
    }
}
