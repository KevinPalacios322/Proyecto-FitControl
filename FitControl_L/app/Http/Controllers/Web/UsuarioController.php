<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\User;
use App\Services\CredencialTemporalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $usuarios = User::with('rol')->whereHas('rol', fn ($rol) => $rol->whereIn('codigo', [Rol::ENTRENADOR, Rol::RECEPCIONISTA]))->when($request->filled('q'), fn ($query) => $query->where(fn ($filtro) => $filtro->where('name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')->orWhere('username', 'like', '%'.$request->q.'%')))->orderBy('name')->paginate(15)->withQueryString();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        return view('usuarios.create', ['roles' => $this->rolesPersonal()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        $rol = Rol::findOrFail($datos['rol_id']);
        $credenciales = app(CredencialTemporalService::class);
        $temporal = $credenciales->password();
        $usuario = User::create($datos + ['username' => $credenciales->username($datos['name']), 'password' => Hash::make($temporal), 'temporary_password' => $temporal]);
        $usuario->sendEmailVerificationNotification();
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado. Debe verificar su correo antes de iniciar sesion.');
    }

    public function edit(User $usuario): View
    {
        $this->verificarPersonal($usuario);
        return view('usuarios.edit', ['usuario' => $usuario, 'roles' => $this->rolesPersonal()]);
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $this->verificarPersonal($usuario);
        $datos = $this->validar($request, $usuario);
        $correoAnterior = $usuario->email;
        $usuario->fill($datos);
        if ($correoAnterior !== $usuario->email) $usuario->email_verified_at = null;
        $usuario->save();
        if ($correoAnterior !== $usuario->email) $usuario->sendEmailVerificationNotification();
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function reenviarVerificacion(User $usuario): RedirectResponse
    {
        $this->verificarPersonal($usuario);
        if ($usuario->hasVerifiedEmail()) return back()->with('success', 'Este usuario ya tiene el correo verificado.');
        $usuario->sendEmailVerificationNotification();

        return back()->with('success', 'Correo de verificacion reenviado a '.$usuario->email.'.');
    }

    private function validar(Request $request, ?User $usuario = null): array
    {
        $roles = $this->rolesPersonal()->pluck('id')->all();
        return $request->validate(['rol_id' => ['required', Rule::in($roles)], 'name' => ['required', 'string', 'max:100'], 'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario?->id)]]);
    }

    private function rolesPersonal()
    {
        return Rol::whereIn('codigo', [Rol::ENTRENADOR, Rol::RECEPCIONISTA])->orderBy('nombre')->get();
    }

    private function verificarPersonal(User $usuario): void
    {
        abort_unless($usuario->tieneRol(Rol::ENTRENADOR, Rol::RECEPCIONISTA), 404);
    }
}
