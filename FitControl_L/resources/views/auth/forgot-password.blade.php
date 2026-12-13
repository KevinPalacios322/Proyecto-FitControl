@extends('layouts.app')

@section('title', 'Recuperar contrasena | FitControl')

@section('content')
    <div class="row justify-content-center align-items-center" style="min-height: 78vh">
        <div class="col-md-7 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 mb-2">Recuperar contrasena</h1>
                    <p class="text-secondary mb-4">Escribe el correo asociado a tu cuenta y te enviaremos un enlace seguro.</p>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label">Correo electronico</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button class="btn btn-primary w-100">Enviar enlace</button>
                    </form>
                    <a href="{{ route('login') }}" class="btn btn-link w-100 mt-2 text-decoration-none">Volver a iniciar sesion</a>
                </div>
            </div>
        </div>
    </div>
@endsection
