@extends('layouts.app')
@section('title', 'Clientes | FitControl')
@section('content')
<div class="d-flex justify-content-between mb-4"><h1 class="h2">Clientes</h1><a class="btn btn-primary" href="{{ route('clientes.create') }}">Nuevo cliente</a></div><form class="row g-2 mb-3" method="GET"><div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Socio, nombre, apellido o correo"></div><div class="col-auto"><button class="btn btn-outline-primary">Buscar</button> <a class="btn btn-outline-secondary" href="{{ route('clientes.index') }}">Limpiar</a></div></form><div id="tabla-clientes">@include('clientes._tabla')</div>
@endsection
