@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card wide">
        <div class="card-body p-4 p-md-5">
            <div class="auth-icon"><i class="bi bi-person-vcard"></i></div>
            <h1 class="h4 text-center mb-1">Crea tu cuenta</h1>
            <p class="text-center text-secondary mb-4">Busca tu DNI y completaremos tu nombre automáticamente.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label for="dni" class="form-label">DNI</label>
                    <div class="input-group input-group-lg has-validation">
                        <input id="dni" type="text" inputmode="numeric" pattern="\d{8}" maxlength="8" class="form-control @error('dni') is-invalid @enderror" name="dni" value="{{ old('dni') }}" placeholder="8 dígitos" required autofocus>
                        <button class="btn btn-primary" type="button" id="btn-buscar">
                            <span id="btn-text"><i class="bi bi-search me-1"></i> Buscar</span>
                            <span id="btn-spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-label="Buscando"></span>
                        </button>
                        @error('dni')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre completo</label>
                    <input id="name" type="text" class="form-control bg-light @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Se completa al buscar tu DNI" required readonly>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label">Contraseña</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" minlength="8">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password-confirm" class="form-label">Confirmar contraseña</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">Registrarme</button>
            </form>

            <p class="text-center text-secondary small mt-4 mb-0">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Inicia sesión</a></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('btn-buscar').addEventListener('click', function () {
    const dni = document.getElementById('dni').value.trim();
    const btnText = document.getElementById('btn-text');
    const btnSpinner = document.getElementById('btn-spinner');

    if (!/^\d{8}$/.test(dni)) {
        return Swal.fire('Atención', 'El DNI debe tener 8 dígitos numéricos.', 'warning');
    }

    btnText.classList.add('d-none');
    btnSpinner.classList.remove('d-none');
    this.disabled = true;

    fetch(`{{ url('/consulta-dni') }}/${dni}`, { headers: { 'Accept': 'application/json' } })
        .then(r => r.status === 429 ? { message: 'Demasiadas consultas. Espera un minuto.' } : r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('name').value = data.nombre_completo;
                Toast.fire({ icon: 'success', title: 'Datos encontrados' });
            } else {
                Swal.fire('No encontrado', data.message || 'No se encontró el DNI.', 'error');
            }
        })
        .catch(() => Swal.fire('Error', 'Hubo un problema con el servicio de DNI.', 'error'))
        .finally(() => {
            btnText.classList.remove('d-none');
            btnSpinner.classList.add('d-none');
            this.disabled = false;
        });
});
</script>
@endpush
