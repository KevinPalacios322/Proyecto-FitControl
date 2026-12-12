<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function show(): View
    {
        return view('perfil.show', ['usuario' => auth()->user()->load(['rol', 'cliente.notasEntrenador.entrenador'])]);
    }
}
