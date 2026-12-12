@extends('layouts.app')
@section('title', 'Registrar entrenamiento | FitControl')
@section('content')
<div class="d-flex justify-content-between mb-4"><div><h1 class="h2 mb-1">{{ $dia->rutina->nombre }} · {{ $dia->nombreDia() }}</h1><p class="text-secondary mb-0">Agrega únicamente los sets que realizaste.</p></div><a class="btn btn-outline-secondary" href="{{ route('entrenamientos.index') }}">Volver</a></div>
<form method="POST" action="{{ route('entrenamientos.store', $dia) }}">@csrf
@foreach($dia->ejercicios as $item)
<div class="card mb-3" data-ejercicio="{{ $item->id }}"><div class="card-body"><h2 class="h5">{{ $item->ejercicio->nombre }}</h2><p class="text-secondary">Referencia: {{ $item->series_objetivo }} series de {{ $item->repeticiones_objetivo }} · descanso sugerido {{ $item->descanso_segundos }} s.</p><div class="sets"></div><button type="button" class="btn btn-outline-primary btn-sm agregar-set" data-ejercicio="{{ $item->id }}">Agregar set</button></div></div>
@endforeach
<button class="btn btn-success">Guardar registro diario</button></form>
<template id="plantilla-set"><div class="row g-2 mb-2 set"><div class="col-auto pt-2"><span class="numero-set"></span></div><div class="col"><input class="form-control" type="number" min="0" step="0.01" placeholder="Peso" required></div><div class="col"><input class="form-control" type="number" min="0" placeholder="Repeticiones" required></div><div class="col"><input class="form-control" type="number" min="0" placeholder="Descanso (segundos)" required></div><div class="col-auto"><button type="button" class="btn btn-outline-danger quitar-set">Quitar</button></div></div></template>
<script>
document.querySelectorAll('.agregar-set').forEach((boton) => boton.addEventListener('click', () => {
    const ejercicio = boton.dataset.ejercicio;
    const contenedor = boton.parentElement.querySelector('.sets');
    const indice = contenedor.querySelectorAll('.set').length;
    const fragmento = document.getElementById('plantilla-set').content.cloneNode(true);
    const fila = fragmento.querySelector('.set');
    fila.querySelector('.numero-set').textContent = `Set ${indice + 1}`;
    const entradas = fila.querySelectorAll('input');
    entradas[0].name = `series[${ejercicio}][${indice}][peso]`;
    entradas[1].name = `series[${ejercicio}][${indice}][repeticiones]`;
    entradas[2].name = `series[${ejercicio}][${indice}][descanso_segundos]`;
    fila.querySelector('.quitar-set').addEventListener('click', () => fila.remove());
    contenedor.appendChild(fragmento);
}));
</script>
@endsection
