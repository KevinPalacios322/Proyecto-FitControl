<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Membresia\IndexMembresiaRequest;
use App\Http\Requests\Membresia\StoreMembresiaRequest;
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

    public function store(StoreMembresiaRequest $r, MembresiaService $s): RedirectResponse
    {
        $s->crear($r->validated());

        return redirect()->route('membresias.index')->with('success', 'Membresía creada correctamente.');
    }
}
