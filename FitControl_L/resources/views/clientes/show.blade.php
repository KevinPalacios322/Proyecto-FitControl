@extends('layouts.app')
@section('title', $cliente->nombre . ' | FitControl')
@section('content')
<div class="d-flex justify-content-between">
    <div><h1 class="h2">{{ $cliente->nombre }} {{ $cliente->apellido }}</h1><p class="text-secondary">{{ $cliente->numero_socio }}</p></div>
    <div>
        @if(! $cliente->tiene_membresia_vigente)
            <a class="btn btn-success" href="{{ route('membresias.create', ['cliente_id' => $cliente->id]) }}">{{ $ultimaMembresia ? 'Renovar membresía' : 'Crear membresía' }}</a>
        @endif
        <a class="btn btn-outline-primary" href="{{ route('clientes.edit', $cliente) }}">Editar</a>
        <form class="d-inline" method="POST" action="{{ route('clientes.destroy', $cliente) }}" onsubmit="return confirm('¿Enviar este cliente a la papelera?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Eliminar</button></form>
    </div>
</div>
<dl class="row">
    <dt class="col-sm-3">Identidad</dt><dd class="col-sm-9">{{ $cliente->documento_identidad }}</dd>
    <dt class="col-sm-3">Teléfono</dt><dd class="col-sm-9">{{ $cliente->telefono }}</dd>
    <dt class="col-sm-3">Correo</dt><dd class="col-sm-9">{{ $cliente->correo }}</dd>
    <dt class="col-sm-3">Membresía</dt><dd class="col-sm-9">
        @if($cliente->tiene_membresia_vigente)
            {{ $ultimaMembresia?->tipoMembresia->nombre }} vigente hasta {{ $ultimaMembresia?->fecha_fin->format('d/m/Y') }}
        @elseif($ultimaMembresia)
            Vencida el {{ $ultimaMembresia->fecha_fin->format('d/m/Y') }}
        @else
            Sin membresía registrada
        @endif
    </dd>
    <dt class="col-sm-3">Nacimiento</dt><dd class="col-sm-9">{{ $cliente->fecha_nacimiento->format('d/m/Y') }}</dd>
</dl>
@endsection
