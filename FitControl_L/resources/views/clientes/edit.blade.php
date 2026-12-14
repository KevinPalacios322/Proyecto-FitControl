@extends('layouts.app')
@section('content')<h1 class="h2 mb-4">Editar cliente</h1><form method="POST" action="{{ route('clientes.update', $cliente) }}" enctype="multipart/form-data">@method('PUT') @include('clientes._form')</form>@endsection
