@extends('layouts.app')
@section('title', 'Nuevo ejercicio | FitControl')
@section('content')<h1 class="h2 mb-4">Nuevo ejercicio</h1><form method="POST" action="{{ route('ejercicios.store') }}">@include('ejercicios._form')</form>@endsection
