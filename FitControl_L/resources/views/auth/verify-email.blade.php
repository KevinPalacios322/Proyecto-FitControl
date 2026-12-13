@extends('layouts.app')

@section('title', 'Verifica tu correo | FitControl')

@section('content')
    <div class="row justify-content-center align-items-center" style="min-height: 78vh">
        <div class="col-md-7 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 mb-2">Verifica tu correo</h1>
                    <p class="text-secondary mb-4">Enviamos un enlace de confirmacion a tu correo. Debes abrirlo antes de poder ingresar a FitControl.</p>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electronico</label>
                            <input id="email" name="email" type="email" value="{{ old('email', session('verification_email')) }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button class="btn btn-primary w-100">Reenviar enlace</button>
                    </form>
                    <a class="btn btn-link w-100 mt-2 text-decoration-none" href="{{ route('login') }}">Volver a iniciar sesion</a>
                </div>
            </div>
        </div>
    </div>
@endsection
