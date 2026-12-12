@extends('layouts.app')
@section('title', 'Actividad | FitControl')
@section('content')
<div class="d-flex justify-content-between mb-4"><h1 class="h2">Mi actividad</h1><a class="btn btn-outline-primary" href="{{ route('entrenamientos.historial') }}">Ver historial</a></div>
<div class="row g-3 mb-4"><div class="col-md-4"><div class="card text-center"><div class="card-body"><div class="display-6">{{ $racha }}</div><div class="text-secondary">días consecutivos</div></div></div></div><div class="col-md-4"><div class="card text-center"><div class="card-body"><div class="display-6">{{ $fechas->count() }}</div><div class="text-secondary">días entrenados</div></div></div></div></div>
<div class="card mb-4"><div class="card-body"><h2 class="h5">Calendario de {{ now()->translatedFormat('F') }}</h2><div class="row row-cols-7 g-2">@foreach($dias as $dia)<div class="col"><div class="border rounded text-center p-2 {{ $fechas->contains($dia->toDateString()) ? 'bg-success text-white' : '' }}">{{ $dia->day }}</div></div>@endforeach</div><small class="text-secondary d-block mt-2">Los días en verde tienen un entrenamiento registrado.</small></div></div>
<div class="card"><div class="card-body"><h2 class="h5">Récords personales</h2>@forelse($records as $record)<div class="border-top py-2 d-flex justify-content-between"><span>{{ $record->registroEjercicio->rutinaEjercicio->ejercicio->nombre }}</span><strong>{{ $record->peso }} kg</strong></div>@empty<p class="text-secondary mb-0">Registra peso en tus sets para ver tus récords.</p>@endforelse</div></div>
@endsection
