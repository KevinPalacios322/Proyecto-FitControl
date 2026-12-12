@extends('layouts.app')
@section('title', 'Registro diario | FitControl')
@section('content')
<div class="d-flex justify-content-between"><div><h1 class="h2 mb-2">Registro diario</h1><p class="text-secondary mb-4">Elige una rutina y el día que vas a registrar.</p></div><a class="btn btn-outline-primary" href="{{ route('entrenamientos.actividad') }}">Mi actividad</a></div>
@if($rutinas->count())@foreach($rutinas as $rutina)<div class="card mb-3"><div class="card-body"><h2 class="h5">{{ $rutina->nombre }}</h2><div class="d-flex flex-wrap gap-2">@foreach($rutina->dias as $dia)<a class="btn btn-outline-primary {{ $dia->ejercicios->count() ? '' : 'disabled' }}" href="{{ route('entrenamientos.show', $dia) }}">{{ $dia->nombreDia() }}</a>@endforeach</div></div></div>@endforeach @else <div class="alert alert-info">Crea una rutina antes de registrar un entrenamiento.</div>@endif
@endsection
