@extends('layouts.app')

@section('title', 'Inicio | FitControl')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Bienvenido, {{ $usuario->name }}</h1>
            <p class="text-secondary mb-0">Rol: {{ $usuario->rol->nombre }}</p>
        </div>

        <div class="d-flex gap-2"><a class="btn btn-outline-primary" href="{{ route('perfil.show') }}">Mi perfil</a><form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">Cerrar sesión</button>
        </form></div>
    </div>
@endsection
