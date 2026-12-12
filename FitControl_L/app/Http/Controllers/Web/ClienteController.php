<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cliente\IndexClienteRequest;
use App\Http\Requests\Cliente\StoreClienteRequest;
use App\Http\Requests\Cliente\UpdateClienteRequest;
use App\Models\Cliente;
use App\Models\EstadoCliente;
use App\Queries\ClienteQuery;
use App\Services\ClienteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(IndexClienteRequest $request, ClienteQuery $query): View
    {
        $datos = ['clientes' => $query->paginar($request->validated()), 'estados' => EstadoCliente::orderBy('nombre')->get()];

        if ($request->ajax()) {
            return view('clientes._tabla', $datos);
        }

        return view('clientes.index', $datos);
    }

    public function create(): View
    {
        return view('clientes.create', ['estados' => EstadoCliente::orderBy('nombre')->get()]);
    }

    public function store(StoreClienteRequest $request, ClienteService $service): RedirectResponse
    {
        $cliente = $service->crear($request->validated());

        return redirect()->route('clientes.show', $cliente)->with('success', 'Cliente creado correctamente.');
    }

    public function show(Cliente $cliente): View
    {
        return view('clientes.show', ['cliente' => $cliente->load('usuario')]);
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', ['cliente' => $cliente->load('usuario'), 'estados' => EstadoCliente::orderBy('nombre')->get()]);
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

    public function papelera(): View
    {
        return view('clientes.papelera', ['clientes' => Cliente::onlyTrashed()->with('estadoCliente')->paginate(15)]);
    }

    public function restaurar(int $id, ClienteService $service): RedirectResponse
    {
        $service->restaurar($id);

        return back()->with('success', 'Cliente restaurado correctamente.');
    }
}
