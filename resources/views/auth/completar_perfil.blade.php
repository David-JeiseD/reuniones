@extends('layouts.app')

@section('title', 'Completar perfil')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body p-4 p-md-5">
            <div class="auth-icon"><i class="bi bi-briefcase"></i></div>
            <p class="text-center small text-primary fw-bold text-uppercase mb-1">Último paso</p>
            <h1 class="h4 text-center mb-1">Tus datos laborales</h1>
            <p class="text-center text-secondary mb-4">Selecciona tu cargo y la UGEL a la que perteneces.</p>

            <form method="POST" action="{{ route('perfil.guardar') }}">
                @csrf
                <div class="mb-3">
                    <label for="cargo" class="form-label">Cargo</label>
                    <select id="cargo" name="cargo" class="form-select form-select-lg @error('cargo') is-invalid @enderror" required>
                        <option value="" disabled @selected(!old('cargo'))>Elige un cargo…</option>
                        @foreach(['Director', 'Auxiliar', 'Docente'] as $c)
                            <option value="{{ $c }}" @selected(old('cargo') === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('cargo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="ugel_id" class="form-label">UGEL</label>
                    <select id="ugel_id" name="ugel_id" class="form-select form-select-lg @error('ugel_id') is-invalid @enderror" required>
                        <option value="" disabled @selected(!old('ugel_id'))>Elige tu UGEL…</option>
                        @foreach($ugels as $ugel)
                            <option value="{{ $ugel->id }}" @selected(old('ugel_id') == $ugel->id)>{{ $ugel->nombre }}</option>
                        @endforeach
                    </select>
                    @error('ugel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">Guardar y continuar <i class="bi bi-arrow-right ms-1"></i></button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="text-center mt-3">
                @csrf
                <button class="btn btn-link btn-sm text-secondary text-decoration-none">No soy yo · cerrar sesión</button>
            </form>
        </div>
    </div>
</div>
@endsection
