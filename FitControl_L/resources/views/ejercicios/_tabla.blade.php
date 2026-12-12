@if($ejercicios->count())
<div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>Código</th><th>Nombre</th><th>Grupo</th><th>Estado</th><th>Equipamientos</th><th></th></tr></thead><tbody>@foreach($ejercicios as $ejercicio)<tr><td>{{ $ejercicio->codigo }}</td><td>{{ $ejercicio->nombre }}</td><td>{{ $ejercicio->grupoMuscular->nombre }}</td><td>{{ $ejercicio->estadoEjercicio->nombre }}</td><td>{{ $ejercicio->equipamientos->pluck('nombre')->join(', ') }}</td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('ejercicios.show', $ejercicio) }}">Ver</a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('ejercicios.edit', $ejercicio) }}">Editar</a></td></tr>@endforeach</tbody></table></div>
{{ $ejercicios->links() }}
@else
<div class="alert alert-info">No se encontraron ejercicios con los criterios indicados.</div>
@endif
