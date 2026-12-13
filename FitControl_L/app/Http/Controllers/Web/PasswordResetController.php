<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate(['email' => ['required', 'email']]);
        $estado = Password::sendResetLink($datos);

        return back()->with(
            $estado === Password::RESET_LINK_SENT ? 'success' : 'error',
            $estado === Password::RESET_LINK_SENT
                ? 'Si el correo existe, enviamos las instrucciones para restablecer tu contrasena.'
                : 'No fue posible enviar el enlace. Intenta nuevamente.'
        );
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $estado = Password::reset($datos, function (User $usuario, string $password): void {
            $usuario->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
        });

        if ($estado !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'El enlace es invalido o ya vencio. Solicita uno nuevo.']);
        }

        return redirect()->route('login')->with('success', 'Contrasena actualizada. Ya puedes iniciar sesion.');
    }
}
