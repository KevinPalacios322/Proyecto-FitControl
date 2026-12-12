@if($clientes->count())
<div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Socio</th><th>Cliente</th><th>Documento</th><th></th></tr></thead><tbody>@foreach($clientes as $cliente)<tr><td>{{ $cliente->numero_socio }}</td><td>{{ $cliente->nombre }} {{ $cliente->apellido }}<br><small>{{ $cliente->correo }}</small></td><td>{{ $cliente->documento_identidad }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('clientes.show', $cliente) }}">Ver</a></td></tr>@endforeach</tbody></table></div>{{ $clientes->links() }}
@else
<div class="alert alert-info">No se encontraron clientes.</div>
@endif
