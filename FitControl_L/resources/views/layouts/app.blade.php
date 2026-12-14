<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FitControl')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/fitcontrol.css') }}" rel="stylesheet">
    <style>.avatar{overflow:hidden}.avatar img{width:100%;height:100%;object-fit:cover}.avatar-lg{width:88px;height:88px;font-size:2rem}</style>
</head>
<body>
@auth
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">Fit<span>Control</span></a>
            <div class="sidebar-label">MENU PRINCIPAL</div>
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('dashboard') }}"><i>H</i>Inicio</a>

                @if(auth()->user()->tieneRol('admin', 'entrenador', 'cliente'))
                    <a class="nav-link" href="{{ route('rutinas.index') }}"><i>R</i>Rutinas</a>
                @endif
                @if(auth()->user()->tieneRol('cliente'))
                    <a class="nav-link" href="{{ route('entrenamientos.index') }}"><i>E</i>Registro diario</a>
                    <a class="nav-link" href="{{ route('progreso.index') }}"><i>P</i>Mi progreso</a>
                @endif
                @if(auth()->user()->tieneRol('entrenador'))
                    <a class="nav-link" href="{{ route('entrenador.clientes.index') }}"><i>C</i>Mis clientes</a>
                @endif
                @if(auth()->user()->tieneRol('admin'))
                    <a class="nav-link" href="{{ route('usuarios.index') }}"><i>U</i>Personal</a>
                @endif
                @if(auth()->user()->tieneRol('admin', 'recepcionista'))
                    <a class="nav-link" href="{{ route('clientes.index') }}"><i>C</i>Clientes</a>
                    <a class="nav-link" href="{{ route('membresias.index') }}"><i>M</i>Membresias</a>
                    <a class="nav-link" href="{{ route('pagos.index') }}"><i>$</i>Pagos</a>
                    <a class="nav-link" href="{{ route('asistencias.index') }}"><i>A</i>Asistencias</a>
                    <a class="nav-link" href="{{ route('reportes.index') }}"><i>R</i>Reportes</a>
                    <a class="nav-link" href="{{ route('asignaciones.entrenador.index') }}"><i>T</i>Entrenadores</a>
                @endif
                @if(auth()->user()->tieneRol('admin', 'entrenador'))
                    <a class="nav-link" href="{{ route('ejercicios.index') }}"><i>E</i>Ejercicios</a>
                @endif
            </nav>
            <div class="sidebar-footer">Gestion inteligente de gimnasio</div>
        </aside>
        <section class="content-area">
            <header class="topbar">
                <span class="text-secondary small">Panel de control</span>
                <div class="user-chip">
                    <div class="avatar">@if(auth()->user()->foto)<img src="{{ asset('storage/'.auth()->user()->foto) }}" alt="Foto de perfil">@else{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}@endif</div>
                    <div>
                        <a class="text-decoration-none text-dark fw-semibold" href="{{ route('perfil.show') }}">{{ auth()->user()->name }}</a>
                        <div class="role-chip">{{ auth()->user()->rol->nombre }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-light btn-sm ms-2">Salir</button>
                    </form>
                </div>
            </header>
            <main class="page-content">
                @if(session('success'))
                    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </section>
    </div>
@else
    <main class="container py-5">@yield('content')</main>
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
