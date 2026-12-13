@extends('layouts.app')

@section('title', 'Personal | FitControl')

@section('content')
    <div class="d-flex justify-content-between mb-4"><div><h1 class="page-title h2 mb-1">Personal</h1><p class="text-secondary mb-0">Entrenadores y recepcion.</p></div><a class="btn btn-primary" href="{{ route('usuarios.create') }}">Nuevo usuario</a></div>
    <form class="row g-2 mb-4"><div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Nombre, correo o usuario"></div><div class="col-auto"><button class="btn btn-outline-primary">Buscar</button> <a class="btn btn-light" href="{{ route('usuarios.index') }}">Limpiar</a></div></form>
    <div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Nombre</th><th>Correo</th><th>Usuario</th><th>Rol</th><th></th></tr></thead><tbody>
        @forelse($usuarios as $usuario)
            <tr><td>{{ $usuario->name }}</td><td>{{ $usuario->email }} @if(! $usuario->hasVerifiedEmail())<span class="badge text-bg-warning">Pendiente</span>@endif</td><td>{{ $usuario->username }}</td><td><span class="badge text-bg-primary">{{ $usuario->rol->nombre }}</span></td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('usuarios.edit', $usuario) }}">Editar</a> @if(! $usuario->hasVerifiedEmail())<form class="d-inline" method="POST" action="{{ route('usuarios.verificacion.reenviar', $usuario) }}">@csrf<button class="btn btn-sm btn-outline-warning">Reenviar correo</button></form>@endif</td></tr>
        @empty
            <tr><td colspan="5" class="text-center py-4">No hay usuarios registrados.</td></tr>
        @endforelse
    </tbody></table></div></div></div>
    {{ $usuarios->links() }}
@endsection
