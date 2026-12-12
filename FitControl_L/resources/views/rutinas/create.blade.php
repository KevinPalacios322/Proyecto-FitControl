@extends('layouts.app')
@section('title', 'Nueva rutina | FitControl')
@section('content')
<h1 class="h2 mb-4">Nueva rutina</h1><form method="POST" action="{{ route('rutinas.store') }}">@csrf <div class="row g-3"><div class="col-md-6"><label class="form-label">Cliente</label><select class="form-select" name="cliente_id" required>@foreach($clientes as $cliente)<option value="{{ $cliente->id }}">{{ $cliente->nombre }} {{ $cliente->apellido }}</option>@endforeach</select></div><div class="col-md-6"><label class="form-label">Nombre</label><input class="form-control" name="nombre" required></div><div class="col-12"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion"></textarea></div></div><button class="btn btn-primary mt-4">Crear rutina</button></form>
@endsection
