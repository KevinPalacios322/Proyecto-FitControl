<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\CredencialesConfirmadas;
use App\Models\EstadoPago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function notice(): View
    {
        return view('auth.verify-email');
    }

    public function verify(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);
        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            $puedeRecibirCredenciales = ! $user->cliente || $user->cliente->membresias()->whereHas('pagos.estadoPago', fn ($q) => $q->where('codigo', EstadoPago::CONFIRMADO))->exists();
            if ($user->temporary_password && $puedeRecibirCredenciales) {
                $user->notify(new CredencialesConfirmadas($user->username, $user->temporary_password));
                $user->temporary_password = null;
                $user->save();
            }
        }

        return redirect()->route('login')->with('success', 'Correo verificado correctamente. Ya puedes iniciar sesion.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $datos = $request->validate(['email' => ['required', 'email']]);
        $usuario = User::where('email', $datos['email'])->first();

        if ($usuario && ! $usuario->hasVerifiedEmail()) {
            $usuario->sendEmailVerificationNotification();
        }

        return back()->with('success', 'Si existe una cuenta pendiente, enviamos un nuevo enlace de verificacion.');
    }
}
