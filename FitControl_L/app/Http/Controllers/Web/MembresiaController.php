<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Membresia\IndexMembresiaRequest;
use App\Http\Requests\Membresia\StoreMembresiaRequest;
use App\Models\Cliente;
use App\Models\TipoMembresia;
use App\Queries\MembresiaQuery;
use App\Services\MembresiaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MembresiaController extends Controller
{
    public function index(IndexMembresiaRequest $r, MembresiaQuery $q): View
    {
        return view('membresias.index', ['membresias' => $q->paginar($r->validated())]);
    }

    public function create(): View
    {
        return view('membresias.create', ['clientes' => Cliente::orderBy('nombre')->get(), 'tipos' => TipoMembresia::where('activo', true)->orderBy('nombre')->get()]);
    }

    public function store(StoreMembresiaRequest $r, MembresiaService $s): RedirectResponse
    {
        $s->crear($r->validated());

        return redirect()->route('membresias.index')->with('success', 'Membresía creada correctamente.');
    }
}
