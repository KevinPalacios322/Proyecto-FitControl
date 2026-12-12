@extends('layouts.app')
@section('title', 'Mis clientes | FitControl')
@section('content')
<h1 class="h2 mb-4">Mis clientes</h1>@if($clientes->count())<div class="row g-3">@foreach($clientes as $cliente)<div class="col-md-6"><div class="card"><div class="card-body"><h2 class="h5">{{ $cliente->nombre }} {{ $cliente->apellido }}</h2><p class="mb-2">{{ $cliente->correo }}</p><a class="btn btn-outline-primary" href="{{ route('entrenador.clientes.show', $cliente) }}">Ver seguimiento</a></div></div></div>@endforeach</div>{{ $clientes->links() }}@else <div class="alert alert-info">Aún no tienes clientes asignados.</div>@endif
@endsection
