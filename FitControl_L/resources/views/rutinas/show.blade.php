@extends('layouts.app')
@section('title', $rutina->nombre . ' | FitControl')
@section('content')
<div class="mb-4"><h1 class="h2">{{ $rutina->nombre }}</h1><p class="text-secondary">{{ $rutina->cliente->nombre }} {{ $rutina->cliente->apellido }}</p></div>
<div class="row g-3">
@foreach($rutina->dias as $dia)
    <div class="col-lg">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">{{ $dia->nombreDia() }}</h2>
                @foreach($dia->ejercicios as $item)
                    <div class="border-top py-2"><strong>{{ $item->ejercicio->nombre }}</strong><br><small>{{ $item->series_objetivo }} series · {{ $item->repeticiones_objetivo }} rep. · {{ $item->descanso_segundos }} s descanso</small></div>
                @endforeach
            </div>
            <div class="card-footer">
                <form method="POST" action="{{ route('rutinas.dias.ejercicios.store', [$rutina, $dia]) }}">
                    @csrf
                    <select class="form-select form-select-sm mb-2" name="ejercicio_id" required><option value="">Agregar ejercicio</option>@foreach($ejercicios as $ejercicio)<option value="{{ $ejercicio->id }}">{{ $ejercicio->nombre }}</option>@endforeach</select>
                    <input class="form-control form-control-sm mb-2" name="series_objetivo" type="number" min="1" value="3" required>
                    <input class="form-control form-control-sm mb-2" name="repeticiones_objetivo" value="8-12" required>
                    <input class="form-control form-control-sm mb-2" name="descanso_segundos" type="number" min="0" value="60" required>
                    <button class="btn btn-sm btn-outline-primary">Agregar</button>
                </form>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
