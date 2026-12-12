@extends('layouts.app')
@section('title', 'Papelera de ejercicios | FitControl')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Papelera de ejercicios</h1><a class="btn btn-outline-primary" href="{{ route('ejercicios.index') }}">Volver</a></div>
@if($ejercicios->count())<div class="table-responsive"><table class="table"><thead><tr><th>Ejercicio</th><th>Grupo</th><th>Estado</th><th></th></tr></thead><tbody>@foreach($ejercicios as $ejercicio)<tr><td>{{ $ejercicio->nombre }}</td><td>{{ $ejercicio->grupoMuscular->nombre }}</td><td>{{ $ejercicio->estadoEjercicio->nombre }}</td><td><form method="POST" action="{{ route('ejercicios.restaurar', $ejercicio->id) }}">@csrf <button class="btn btn-sm btn-outline-success">Restaurar</button></form></td></tr>@endforeach</tbody></table></div>{{ $ejercicios->links() }}@else <div class="alert alert-info">La papelera está vacía.</div>@endif
@endsection
