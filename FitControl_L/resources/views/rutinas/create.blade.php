@extends('layouts.app')

@section('title', 'Nueva rutina | FitControl')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-primary fw-semibold mb-1">PLANIFICACIÓN</p>
                <h1 class="h2 mb-1">Crear rutina</h1>
                <p class="text-secondary mb-0">La rutina se organizará automáticamente de lunes a viernes.</p>
            </div>
            <a class="btn btn-light" href="{{ route('rutinas.index') }}">Volver</a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('rutinas.store') }}">
                    @csrf

                    @if($clienteSeleccionado)
                        <div class="rounded-3 bg-light border p-3 mb-4">
                            <span class="text-secondary small d-block">CLIENTE SELECCIONADO</span>
                            <strong>{{ $clienteSeleccionado->nombre }} {{ $clienteSeleccionado->apellido }}</strong>
                            <input type="hidden" name="cliente_id" value="{{ $clienteSeleccionado->id }}">
                        </div>
                    @else
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Cliente</label>
                            <select class="form-select" name="cliente_id" required>
                                <option value="">Selecciona un cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>{{ $cliente->nombre }} {{ $cliente->apellido }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre de la rutina</label>
                        <input class="form-control" name="nombre" value="{{ old('nombre') }}" placeholder="Ej.: Fuerza e hipertrofia" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Descripción <span class="text-secondary">(opcional)</span></label>
                        <textarea class="form-control" name="descripcion" rows="4" placeholder="Objetivo o indicaciones generales de la rutina">{{ old('descripcion') }}</textarea>
                    </div>
                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Crear rutina</button>
                        <a class="btn btn-outline-secondary" href="{{ route('rutinas.index') }}">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
