<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\EstadoPago;
use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Rol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $identificador = $request->input('login', $request->input('username'));
        $campo = filter_var($identificador, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [$campo => $identificador, 'password' => $request->input('password')];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['login' => 'Credenciales incorrectas.'])
                ->onlyInput('login');
        }

        $usuario = Auth::user();
        if (! $usuario->hasVerifiedEmail()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('verification.notice')->with('verification_email', $usuario->email);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function dashboard(): View
    {
        $usuario = auth()->user()->load('rol');
        $alertas = collect();

        if ($usuario->tieneRol(Rol::ADMIN, Rol::RECEPCIONISTA)) {
            $porVencer = Membresia::whereDate('fecha_fin', '>=', today())->whereDate('fecha_fin', '<=', today()->copy()->addDays(7))->count();
            $pagosPendientes = Pago::whereHas('estadoPago', fn ($q) => $q->where('codigo', EstadoPago::PENDIENTE))->count();
            if ($porVencer) $alertas->push(['tipo' => 'warning', 'mensaje' => "Hay $porVencer membresias proximas a vencer.", 'url' => route('reportes.index')]);
            if ($pagosPendientes) $alertas->push(['tipo' => 'info', 'mensaje' => "Hay $pagosPendientes pagos pendientes de confirmar.", 'url' => route('pagos.index')]);
        }

        if ($usuario->tieneRol(Rol::ENTRENADOR)) {
            $sinRutina = $usuario->clientesAsignados()->whereDoesntHave('rutinas')->count();
            $sinProgreso = $usuario->clientesAsignados()->whereDoesntHave('progresos', fn ($q) => $q->whereDate('fecha', '>=', today()->subDays(30)))->count();
            if ($sinRutina) $alertas->push(['tipo' => 'warning', 'mensaje' => "$sinRutina clientes asignados aun no tienen rutina.", 'url' => route('entrenador.clientes.index')]);
            if ($sinProgreso) $alertas->push(['tipo' => 'info', 'mensaje' => "$sinProgreso clientes no han registrado progreso en los ultimos 30 dias.", 'url' => route('entrenador.clientes.index')]);
        }

        if ($usuario->tieneRol(Rol::CLIENTE) && $usuario->cliente) {
            $membresia = $usuario->cliente->membresias()->with('estadoMembresia')->latest('fecha_fin')->first();
            $vigente = $membresia && $membresia->estadoMembresia->permite_acceso && $membresia->fecha_inicio->lte(today()) && $membresia->fecha_fin->gte(today()) && $membresia->pagos()->whereHas('estadoPago', fn ($q) => $q->where('codigo', EstadoPago::CONFIRMADO))->exists();
            if (! $vigente) $alertas->push(['tipo' => 'danger', 'mensaje' => 'No tienes una membresia vigente. Solicita una renovacion en recepcion.', 'url' => route('perfil.show')]);
            elseif ($membresia->fecha_fin->lte(today()->copy()->addDays(7))) $alertas->push(['tipo' => 'warning', 'mensaje' => 'Tu membresia vence el '.$membresia->fecha_fin->format('d/m/Y').'.', 'url' => route('perfil.show')]);
            $notasNuevas = $usuario->cliente->notasEntrenador()->whereNull('leida_en')->count();
            if ($notasNuevas) $alertas->push(['tipo' => 'info', 'mensaje' => "Tienes $notasNuevas nota(s) nueva(s) de tu entrenador.", 'url' => route('perfil.show')]);
        }

        return view('dashboard', compact('usuario', 'alertas'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
