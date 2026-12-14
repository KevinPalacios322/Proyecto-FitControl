<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function show(): View
    {
        $usuario = auth()->user()->load(['rol', 'cliente.notasEntrenador.entrenador', 'cliente.notasEntrenador.rutina']);
        if ($usuario->cliente) $usuario->cliente->notasEntrenador()->whereNull('leida_en')->update(['leida_en' => now()]);
        return view('perfil.show', compact('usuario'));
    }

    public function actualizarFoto(Request $request): RedirectResponse
    {
        $request->validate(['foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']]);
        $usuario = $request->user();
        abort_unless($usuario->cliente, 403);
        if ($usuario->foto) Storage::disk('public')->delete($usuario->foto);
        $usuario->foto = $request->file('foto')->store('perfiles', 'public');
        $usuario->save();

        return back()->with('success', 'Foto de perfil actualizada correctamente.');
    }
}
