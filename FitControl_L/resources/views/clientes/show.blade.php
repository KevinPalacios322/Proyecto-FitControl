@extends('layouts.app')
@section('title', $cliente->nombre . ' | FitControl')
@section('content')
<div class="d-flex justify-content-between">
    <div><h1 class="h2">{{ $cliente->nombre }} {{ $cliente->apellido }}</h1><p class="text-secondary">{{ $cliente->numero_socio }}</p></div>
    <div>
        <a class="btn btn-outline-primary" href="{{ route('clientes.tarjeta.edit', $cliente) }}">{{ $cliente->tarjeta ? 'Gestionar tarjeta' : 'Asignar tarjeta' }}</a>
        @if(! $cliente->usuario?->hasVerifiedEmail())
            <form class="d-inline" method="POST" action="{{ route('clientes.verificacion.reenviar', $cliente) }}">@csrf<button class="btn btn-warning">Reenviar correo</button></form>
        @endif
        @if(! $cliente->tiene_membresia_vigente)
            <a class="btn btn-success" href="{{ route('clientes.membresias.create', $cliente) }}">{{ $ultimaMembresia ? 'Renovar membresía' : 'Crear membresía' }}</a>
        @endif
        <a class="btn btn-outline-primary" href="{{ route('clientes.edit', $cliente) }}">Editar</a>
        <form class="d-inline" method="POST" action="{{ route('clientes.destroy', $cliente) }}" onsubmit="return confirm('¿Enviar este cliente a la papelera?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Eliminar</button></form>
    </div>
</div>
<dl class="row">
    <dt class="col-sm-3">Identidad</dt><dd class="col-sm-9">{{ $cliente->documento_identidad }}</dd>
    <dt class="col-sm-3">Teléfono</dt><dd class="col-sm-9">{{ $cliente->telefono }}</dd>
    <dt class="col-sm-3">Correo</dt><dd class="col-sm-9">{{ $cliente->correo }}</dd>
    <dt class="col-sm-3">Verificacion</dt><dd class="col-sm-9">{{ $cliente->usuario?->hasVerifiedEmail() ? 'Correo verificado' : 'Pendiente de verificacion' }}</dd>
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
<div class="card mt-4"><div class="card-body p-0"><div class="p-3 border-bottom"><h2 class="h5 mb-0">Historial de pagos</h2></div><div class="table-responsive"><table class="table"><thead><tr><th>Membresía</th><th>Fecha</th><th>Método</th><th>Monto</th><th>Estado</th><th>Recibo</th></tr></thead><tbody>@forelse($pagos as $pago)<tr><td>{{ $pago->membresia->codigo }}</td><td>{{ $pago->fecha_pago?->format('d/m/Y') ?? 'Pendiente' }}</td><td>{{ $pago->metodoPago->nombre }}</td><td>L {{ $pago->monto }}</td><td>{{ $pago->estadoPago->nombre }}</td><td>{{ $pago->numero_recibo ?? '—' }}</td></tr>@empty<tr><td colspan="6" class="text-center py-4">No hay pagos registrados.</td></tr>@endforelse</tbody></table></div></div></div>
@endsection
