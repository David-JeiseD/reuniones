@extends('layouts.app')

@section('title', 'UGELs')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>UGELs</h1>
            <p class="subtitle">Unidades de gestión que los usuarios eligen al completar su perfil.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h6 mb-3"><i class="bi bi-plus-circle me-1 text-primary"></i> Nueva UGEL</h2>
                    <form action="{{ route('ugels.store') }}" method="POST">
                        @csrf
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="form-control @error('nombre') is-invalid @enderror" placeholder="Ej: UGEL Huánuco" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <button class="btn btn-primary w-100 mt-3">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th class="ps-4">Nombre</th><th class="text-center">Usuarios</th><th class="text-end pe-4">Acción</th></tr></thead>
                        <tbody>
                            @forelse($ugels as $u)
                                <tr>
                                    <td class="ps-4 fw-semibold"><i class="bi bi-building text-secondary me-2"></i>{{ $u->nombre }}</td>
                                    <td class="text-center"><span class="badge badge-soft-primary">{{ $u->users_count }}</span></td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('ugels.destroy', $u->id) }}" method="POST" class="d-inline js-confirm" data-nombre="{{ $u->nombre }}">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" @disabled($u->users_count) @if($u->users_count) title="Tiene usuarios asignados" @endif><i class="bi bi-trash"></i> Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3"><div class="empty-state"><i class="bi bi-building"></i>No hay UGELs registradas.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.js-confirm').forEach(form => form.addEventListener('submit', e => {
    e.preventDefault();
    Swal.fire({
        title: '¿Eliminar UGEL?', text: form.dataset.nombre, icon: 'warning',
        showCancelButton: true, confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar', confirmButtonColor: '#dc2626',
    }).then(r => r.isConfirmed && form.submit());
}));
</script>
@endpush
