@extends('layouts.app')
@section('title', $ejercicio->nombre . ' | FitControl')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">{{ $ejercicio->nombre }}</h1><div><a class="btn btn-outline-secondary" href="{{ route('ejercicios.edit', $ejercicio) }}">Editar</a> <a class="btn btn-outline-primary" href="{{ route('ejercicios.index') }}">Volver</a></div></div>
<dl class="row"><dt class="col-sm-3">Código</dt><dd class="col-sm-9">{{ $ejercicio->codigo }}</dd><dt class="col-sm-3">Grupo muscular</dt><dd class="col-sm-9">{{ $ejercicio->grupoMuscular->nombre }}</dd><dt class="col-sm-3">Estado</dt><dd class="col-sm-9">{{ $ejercicio->estadoEjercicio->nombre }}</dd><dt class="col-sm-3">Equipamientos</dt><dd class="col-sm-9">{{ $ejercicio->equipamientos->pluck('nombre')->join(', ') }}</dd><dt class="col-sm-3">Descripción</dt><dd class="col-sm-9">{{ $ejercicio->descripcion ?: 'Sin descripción.' }}</dd><dt class="col-sm-3">Instrucciones</dt><dd class="col-sm-9" style="white-space: pre-line">{{ $ejercicio->instrucciones }}</dd></dl>
<form method="POST" action="{{ route('ejercicios.destroy', $ejercicio) }}" onsubmit="return confirm('¿Enviar este ejercicio a la papelera?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Enviar a papelera</button></form>
@if($ejercicio->video_url)<div class="mb-4"><a class="btn btn-outline-primary" href="{{ $ejercicio->video_url }}" target="_blank" rel="noopener noreferrer">Ver video demostrativo</a></div>@endif
@endsection
