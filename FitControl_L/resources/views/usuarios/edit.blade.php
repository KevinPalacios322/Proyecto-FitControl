@extends('layouts.app')
@section('title', 'Editar usuario | FitControl')
@section('content')<h1 class="page-title h2 mb-4">Editar usuario</h1><form method="POST" action="{{ route('usuarios.update', $usuario) }}" enctype="multipart/form-data">@method('PUT') @include('usuarios._form')</form>@endsection
