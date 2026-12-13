@extends('layouts.app')

@section('title', 'Iniciar sesión | FitControl')

@section('content')
    <div class="row justify-content-center align-items-center" style="min-height: 78vh">
        <div class="col-md-7 col-lg-5">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="p-4 text-white" style="background: linear-gradient(135deg, #102a43, #1769aa)">
                    <div class="small text-uppercase fw-semibold opacity-75 mb-2">FitControl</div>
                    <h1 class="h3 mb-1">Bienvenido de nuevo</h1>
                    <p class="mb-0 opacity-75">Gestiona tu entrenamiento o tu gimnasio.</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <h1 class="h3 mb-2">FitControl</h1>
                    <p class="text-secondary mb-4">Inicia sesión para continuar.</p>

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="login" class="form-label">Usuario o correo</label>
                            <input id="login" name="login" type="text" class="form-control @error('login') is-invalid @enderror" value="{{ old('login') }}" required autofocus autocomplete="username">
                            @error('login')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input id="remember" name="remember" type="checkbox" value="1" class="form-check-input">
                            <label for="remember" class="form-check-label">Recordarme</label>
                        </div>

                        <div class="text-end mb-4">
                            <a href="{{ route('password.request') }}" class="small text-decoration-none">Olvide mi contrasena</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
