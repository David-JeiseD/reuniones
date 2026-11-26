@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
@php $user = auth()->user(); @endphp
<div class="container" style="max-width: 880px">
    <div class="page-header">
        <div>
            <h1>Mi perfil</h1>
            <p class="subtitle">Mantén tus datos laborales actualizados.</p>
        </div>
    </div>

    <form action="{{ route('perfil.actualizar') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-body p-4">
                        <img id="avatarPreview" src="{{ $user->avatar_url }}" class="avatar avatar-xl border border-4 border-white shadow mb-3" alt="Foto de perfil">
                        <h2 class="h6 mb-0">{{ $user->name }}</h2>
                        <p class="small text-secondary mb-3">DNI {{ $user->dni }}</p>
                        <label for="avatar" class="btn btn-outline-primary btn-sm"><i class="bi bi-camera me-1"></i> Cambiar foto</label>
                        <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg" class="d-none"
                               onchange="this.files[0] && (document.getElementById('avatarPreview').src = URL.createObjectURL(this.files[0]))">
                        <div class="form-text">JPG o PNG, máx. 2 MB</div>
                        @error('avatar')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre completo</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label for="cargo" class="form-label">Cargo</label>
                                <select id="cargo" name="cargo" class="form-select @error('cargo') is-invalid @enderror" required>
                                    <option value="" disabled @selected(!in_array(old('cargo', $user->cargo), $cargos))>Elige…</option>
                                    @foreach($cargos as $c)
                                        <option value="{{ $c }}" @selected(old('cargo', $user->cargo) === $c)>{{ $c }}</option>
                                    @endforeach
                                </select>
                                @error('cargo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-sm-6">
                                <label for="ugel_id" class="form-label">UGEL</label>
                                <select id="ugel_id" name="ugel_id" class="form-select @error('ugel_id') is-invalid @enderror" required>
                                    @foreach($ugels as $ugel)
                                        <option value="{{ $ugel->id }}" @selected(old('ugel_id', $user->ugel_id) == $ugel->id)>{{ $ugel->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('ugel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i> Guardar cambios</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
