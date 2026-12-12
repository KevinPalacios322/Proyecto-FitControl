<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FitControl')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @auth
        <nav class="navbar navbar-expand bg-white border-bottom"><div class="container"><a class="navbar-brand" href="{{ route('dashboard') }}">FitControl</a><a class="nav-link" href="{{ route('rutinas.index') }}">Rutinas</a>@if(auth()->user()->tieneRol('cliente'))<a class="nav-link" href="{{ route('entrenamientos.index') }}">Registro diario</a><a class="nav-link" href="{{ route('progreso.index') }}">Mi progreso</a>@endif @if(auth()->user()->tieneRol('admin'))<a class="nav-link" href="{{ route('clientes.index') }}">Clientes</a><a class="nav-link" href="{{ route('membresias.index') }}">Membresías</a><a class="nav-link" href="{{ route('pagos.index') }}">Pagos</a><a class="nav-link" href="{{ route('asistencias.index') }}">Asistencias</a>@endif @if(auth()->user()->tieneRol('admin', 'entrenador'))<a class="nav-link" href="{{ route('ejercicios.index') }}">Ejercicios</a>@endif <a class="nav-link ms-auto" href="{{ route('perfil.show') }}">Mi perfil</a></div></nav>
    @endauth
    <main class="container py-5">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @yield('content')
    </main>
</body>
</html>
