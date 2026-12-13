<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\User;
use App\Services\CredencialTemporalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $usuarios = User::with('rol')->whereHas('rol', fn ($rol) => $rol->whereIn('codigo', [Rol::ENTRENADOR, Rol::RECEPCIONISTA]))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($f) => $f->where('name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')->orWhere('username', 'like', '%'.$request->q.'%')))
            ->orderBy('name')->paginate(15);
        return response()->json($usuarios);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validar($request);
        $rol = Rol::findOrFail($datos['rol_id']);
        $credenciales = app(CredencialTemporalService::class);
        $temporal = $credenciales->password();
        $usuario = User::create($datos + ['username' => $credenciales->username($datos['name']), 'password' => Hash::make($temporal), 'temporary_password' => $temporal]);
        $usuario->sendEmailVerificationNotification();
        $usuario->load('rol');
        return response()->json(['message' => 'Usuario creado.', 'usuario' => $usuario], 201);
    }

    public function show(User $usuario): JsonResponse
    {
        $this->verificarPersonal($usuario);
        return response()->json(['usuario' => $usuario->load('rol')]);
    }

    public function update(Request $request, User $usuario): JsonResponse
    {
        $this->verificarPersonal($usuario);
        $datos = $this->validar($request, $usuario);
        $correoAnterior = $usuario->email;
        $usuario->fill($datos);
        if ($correoAnterior !== $usuario->email) $usuario->email_verified_at = null;
        $usuario->save();
        if ($correoAnterior !== $usuario->email) $usuario->sendEmailVerificationNotification();
        return response()->json(['message' => 'Usuario actualizado.', 'usuario' => $usuario->fresh()->load('rol')]);
    }

    private function validar(Request $request, ?User $usuario = null): array
    {
        $roles = Rol::whereIn('codigo', [Rol::ENTRENADOR, Rol::RECEPCIONISTA])->pluck('id')->all();
        return $request->validate(['rol_id' => ['required', Rule::in($roles)], 'name' => ['required', 'string', 'max:100'], 'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario?->id)]]);
    }

    private function verificarPersonal(User $usuario): void
    {
        abort_unless($usuario->tieneRol(Rol::ENTRENADOR, Rol::RECEPCIONISTA), 404);
    }
}
