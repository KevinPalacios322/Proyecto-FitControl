@extends('layouts.app')

@section('title', 'Inicio | FitControl')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <p class="text-primary fw-semibold mb-1">{{ now()->translatedFormat('l, d \d\e F') }}</p>
            <h1 class="page-title h2 mb-1">Hola, {{ $usuario->name }}</h1>
            <p class="text-secondary mb-0">Todo lo importante de tu gimnasio, en un solo lugar.</p>
        </div>
        <a class="btn btn-outline-primary mt-3 mt-md-0" href="{{ route('perfil.show') }}">Ver mi perfil</a>
    </div>

    @if($alertas->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Alertas para ti</h2>
                @foreach($alertas as $alerta)
                    <a href="{{ $alerta['url'] }}" class="alert alert-{{ $alerta['tipo'] }} d-flex justify-content-between align-items-center text-decoration-none mb-2">
                        <span>{{ $alerta['mensaje'] }}</span><span>Ver</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="row g-4">
        @if($usuario->tieneRol('cliente'))
            <div class="col-md-4"><a class="text-decoration-none" href="{{ route('entrenamientos.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">E</div><h2 class="h5 text-dark">Registro diario</h2><p class="text-secondary mb-0">Guarda tus sets, pesos y descansos.</p></div></a></div>
            <div class="col-md-4"><a class="text-decoration-none" href="{{ route('rutinas.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">R</div><h2 class="h5 text-dark">Mis rutinas</h2><p class="text-secondary mb-0">Consulta tu planificacion semanal.</p></div></a></div>
            <div class="col-md-4"><a class="text-decoration-none" href="{{ route('progreso.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">P</div><h2 class="h5 text-dark">Mi progreso</h2><p class="text-secondary mb-0">Mide tu evolucion y tus objetivos.</p></div></a></div>
        @elseif($usuario->tieneRol('entrenador'))
            <div class="col-md-6"><a class="text-decoration-none" href="{{ route('entrenador.clientes.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">C</div><h2 class="h5 text-dark">Mis clientes</h2><p class="text-secondary mb-0">Da seguimiento a tus clientes asignados.</p></div></a></div>
            <div class="col-md-6"><a class="text-decoration-none" href="{{ route('ejercicios.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">E</div><h2 class="h5 text-dark">Ejercicios</h2><p class="text-secondary mb-0">Administra la biblioteca de ejercicios.</p></div></a></div>
        @else
            <div class="col-md-3"><a class="text-decoration-none" href="{{ route('clientes.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">C</div><h2 class="h5 text-dark">Clientes</h2><p class="text-secondary mb-0">Registra y consulta clientes.</p></div></a></div>
            <div class="col-md-3"><a class="text-decoration-none" href="{{ route('asistencias.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">A</div><h2 class="h5 text-dark">Asistencias</h2><p class="text-secondary mb-0">Controla las entradas del dia.</p></div></a></div>
            <div class="col-md-3"><a class="text-decoration-none" href="{{ route('pagos.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">$</div><h2 class="h5 text-dark">Pagos</h2><p class="text-secondary mb-0">Gestiona cobros y confirmaciones.</p></div></a></div>
            <div class="col-md-3"><a class="text-decoration-none" href="{{ route('reportes.index') }}"><div class="metric-card h-100"><div class="metric-icon mb-3">R</div><h2 class="h5 text-dark">Reportes</h2><p class="text-secondary mb-0">Revisa ingresos y alertas.</p></div></a></div>
        @endif
    </div>
@endsection
