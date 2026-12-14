<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\TarjetaCliente;
use Illuminate\Http\Request;

class TarjetaController extends Controller
{
    public function edit(Cliente $cliente)
    {
        return view('tarjeta.edit', ['cliente' => $cliente, 'tarjeta' => $cliente->tarjeta]);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $datos = $request->validate(['titular' => ['required', 'string', 'max:100'], 'marca' => ['required', 'in:Visa,Mastercard,American Express'], 'numero' => ['required', 'digits_between:12,19'], 'activa' => ['nullable', 'boolean']]);
        TarjetaCliente::updateOrCreate(['cliente_id' => $cliente->id], ['titular' => $datos['titular'], 'marca' => $datos['marca'], 'ultimos_cuatro' => substr($datos['numero'], -4), 'activa' => $request->boolean('activa', true)]);

        return redirect()->route('clientes.show', $cliente)->with('success', 'Tarjeta simulada registrada para el cliente.');
    }
}
