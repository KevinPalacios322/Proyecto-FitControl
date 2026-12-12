@extends('layouts.app')
@section('title', 'Historial | FitControl')
@section('content')
<div class="d-flex justify-content-between mb-4"><h1 class="h2">Historial de entrenamientos</h1><a class="btn btn-outline-primary" href="{{ route('entrenamientos.actividad') }}">Mi actividad</a></div>
@forelse($sesiones as $sesion)<div class="card mb-3"><div class="card-body"><h2 class="h5">{{ $sesion->fecha->format('d/m/Y') }} · {{ $sesion->dia->rutina->nombre }} · {{ $sesion->dia->nombreDia() }}</h2>@foreach($sesion->registrosEjercicio as $registro)<div class="border-top pt-2 mt-2"><strong>{{ $registro->rutinaEjercicio->ejercicio->nombre }}</strong><div>@foreach($registro->series as $serie)<span class="badge text-bg-light me-1">Set {{ $serie->numero }}: {{ $serie->peso ? $serie->peso.' kg · ' : '' }}{{ $serie->repeticiones }} rep · {{ $serie->descanso_segundos ?? 0 }} s</span>@endforeach</div></div>@endforeach</div></div>@empty<div class="alert alert-info">Aún no tienes entrenamientos registrados.</div>@endforelse
{{ $sesiones->links() }}
@endsection
