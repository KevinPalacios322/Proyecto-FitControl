@extends('layouts.app')

@section('title', 'Inicio | FitControl')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Bienvenido, {{ auth()->user()->name }}</h1>
            <p class="text-secondary mb-0">La gestión de FitControl estará disponible aquí.</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">Cerrar sesión</button>
        </form>
    </div>
@endsection
