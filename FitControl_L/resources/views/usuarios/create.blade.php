@extends('layouts.app')
@section('title', 'Nuevo usuario | FitControl')
@section('content')<h1 class="page-title h2 mb-4">Nuevo usuario</h1><form method="POST" action="{{ route('usuarios.store') }}" enctype="multipart/form-data">@include('usuarios._form')</form>@endsection
