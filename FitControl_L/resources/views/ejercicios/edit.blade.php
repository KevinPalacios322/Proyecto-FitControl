@extends('layouts.app')
@section('title', 'Editar ejercicio | FitControl')
@section('content')<h1 class="h2 mb-4">Editar ejercicio</h1><form method="POST" action="{{ route('ejercicios.update', $ejercicio) }}">@method('PUT') @include('ejercicios._form')</form>@endsection
