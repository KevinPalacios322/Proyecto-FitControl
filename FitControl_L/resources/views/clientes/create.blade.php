@extends('layouts.app')
@section('content')<h1 class="h2 mb-4">Nuevo cliente</h1><form method="POST" action="{{ route('clientes.store') }}" enctype="multipart/form-data">@include('clientes._form')</form>@endsection
