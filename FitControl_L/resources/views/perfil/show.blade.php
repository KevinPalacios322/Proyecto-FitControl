@extends('layouts.app')
@section('title', 'Mi perfil | FitControl')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Mi perfil</h1><a class="btn btn-outline-primary" href="{{ route('dashboard') }}">Volver</a></div>
<dl class="row"><dt class="col-sm-3">Nombre</dt><dd class="col-sm-9">{{ $usuario->name }}</dd><dt class="col-sm-3">Usuario</dt><dd class="col-sm-9">{{ $usuario->username }}</dd><dt class="col-sm-3">Correo</dt><dd class="col-sm-9">{{ $usuario->email }}</dd><dt class="col-sm-3">Rol</dt><dd class="col-sm-9">{{ $usuario->rol->nombre }}</dd>@if($usuario->cliente)<dt class="col-sm-3">Número de socio</dt><dd class="col-sm-9">{{ $usuario->cliente->numero_socio }}</dd><dt class="col-sm-3">Estado</dt><dd class="col-sm-9">{{ $usuario->cliente->estadoCliente->nombre }}</dd>@endif</dl>
@endsection
