@extends('layouts.app')
@section('title', 'Rutinas | FitControl')
@section('content')
<div class="d-flex justify-content-between mb-4"><h1 class="h2">Rutinas</h1><a class="btn btn-primary" href="{{ route('rutinas.create') }}">Nueva rutina</a></div>
@if($rutinas->count())<div class="row g-3">@foreach($rutinas as $rutina)<div class="col-md-6"><div class="card"><div class="card-body"><h2 class="h5">{{ $rutina->nombre }}</h2><p class="mb-2">Cliente: {{ $rutina->cliente->nombre }} {{ $rutina->cliente->apellido }}</p><a class="btn btn-outline-primary" href="{{ route('rutinas.show', $rutina) }}">Editar rutina</a> <form class="d-inline" method="POST" action="{{ route('rutinas.destroy', $rutina) }}" onsubmit="return confirm('¿Eliminar esta rutina?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Eliminar</button></form></div></div></div>@endforeach</div>{{ $rutinas->links() }}@else <div class="alert alert-info">Aún no hay rutinas disponibles.</div>@endif
@endsection
