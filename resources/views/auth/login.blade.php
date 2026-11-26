@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body p-4 p-md-5">
            <div class="auth-icon"><i class="bi bi-person-lock"></i></div>
            <h1 class="h4 text-center mb-1">Bienvenido de nuevo</h1>
            <p class="text-center text-secondary mb-4">Ingresa para marcar tu asistencia.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label for="password" class="form-label">Contraseña</label>
                        @if (Route::has('password.request'))
                            <a class="small text-decoration-none" href="{{ route('password.request') }}">¿La olvidaste?</a>
                        @endif
                    </div>
                    <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                    <label class="form-check-label" for="remember">Mantener sesión iniciada</label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">Ingresar</button>
            </form>

            @if (Route::has('register'))
                <p class="text-center text-secondary small mt-4 mb-0">¿No tienes cuenta? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Regístrate con tu DNI</a></p>
            @endif
        </div>
    </div>
</div>
@endsection
