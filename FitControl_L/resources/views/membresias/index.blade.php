@extends('layouts.app')
@section('title', 'Membresías | FitControl')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title h2 mb-1">Planes de membresía</h1><p class="text-secondary mb-0">Selecciona un plan para ver sus clientes asociados.</p></div>
    <a class="btn btn-primary" href="{{ route('membresias.create') }}">Nueva membresía</a>
</div>
<div class="row g-4 mb-5">
@foreach($tipos as $tipo)
    <div class="col-md-6 col-xl-4"><a class="text-decoration-none" href="{{ route('membresias.tipo', $tipo) }}"><div class="card h-100"><div class="card-body"><div class="d-flex justify-content-between"><h2 class="h4 text-dark">{{ $tipo->nombre }}</h2><span class="badge text-bg-primary">{{ $tipo->duracion_dias }} días</span></div><div class="display-6 fw-bold text-primary my-3">L {{ $tipo->precio_base }}</div><ul class="list-unstyled text-secondary mb-0"><li class="mb-2">✓ Acceso al gimnasio</li><li class="mb-2">✓ Rutinas y registro diario</li><li>✓ Progreso e historial</li>@if($tipo->incluye_entrenador)<li class="text-success fw-semibold mt-2">✓ Entrenador asignado</li>@endif</ul></div></div></a></div>
@endforeach
</div>
<h2 class="h4 mb-3">Historial de membresías</h2>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table"><thead><tr><th>Código</th><th>Cliente</th><th>Tipo</th><th>Vigencia</th><th>Precio</th></tr></thead><tbody>@forelse($membresias as $m)<tr><td>{{ $m->codigo }}</td><td>{{ $m->cliente->nombre }} {{ $m->cliente->apellido }}</td><td>{{ $m->tipoMembresia->nombre }}</td><td>{{ $m->fecha_inicio->format('d/m/Y') }} – {{ $m->fecha_fin->format('d/m/Y') }}</td><td>L {{ $m->precio_contratado }}</td></tr>@empty<tr><td colspan="5" class="text-center py-4">No hay membresías registradas.</td></tr>@endforelse</tbody></table></div></div></div>
{{ $membresias->links() }}
@endsection
