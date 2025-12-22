@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Control de Asistencia</h3>
            <span class="text-muted">{{ $meeting->titulo }} | {{ \Carbon\Carbon::parse($meeting->fecha)->format('d/m/Y') }}</span>
        </div>
        <div>
            <a href="{{ route('admin.meetings.pdf', $meeting->id) }}" class="btn btn-danger shadow-sm">
                <i class="bi bi-file-earmark-pdf"></i> Descargar Reporte PDF
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary shadow-sm">Volver</a>
        </div>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">DNI / Foto</th>
                            <th>Nombre Completo</th>
                            <th>Cargo / UGEL</th>
                            <th class="text-center">Bloque</th>
                            <th>Entrada / Estado</th>
                            <th>Salida</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($asistencias as $as)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $as->user->avatar ? asset('storage/'.$as->user->avatar) : 'https://ui-avatars.com/api/?name='.$as->user->name }}" 
                                         class="rounded-circle me-3 border" style="width: 45px; height: 45px; object-fit: cover;">
                                    <span class="fw-bold">{{ $as->user->dni }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $as->user->name }}</div>
                                <small class="text-muted">{{ $as->user->email }}</small>
                            </td>
                            <td>
                                <div>{{ $as->user->cargo }}</div>
                                <small class="badge bg-light text-dark border">{{ $as->user->ugel->nombre ?? 'Sin UGEL' }}</small>
                            </td>
                            <td class="text-center">
                                @if($as->bloque == 'Mañana')
                                    <span class="badge rounded-pill bg-warning text-dark"><i class="bi bi-sun"></i> Mañana</span>
                                @else
                                    <span class="badge rounded-pill bg-info text-dark"><i class="bi bi-moon-stars"></i> Tarde</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-success">{{ \Carbon\Carbon::parse($as->entrada)->format('H:i A') }}</div>
                                <small class="badge {{ $as->estado == 'Tardanza' ? 'bg-danger' : 'bg-success' }}" style="font-size: 0.7rem;">
                                    {{ $as->estado }}
                                </small>
                            </td>
                            <td>
                                @if($as->salida)
                                    <div class="fw-bold text-danger">{{ \Carbon\Carbon::parse($as->salida)->format('H:i A') }}</div>
                                @else
                                    <span class="text-muted small italic">No registra salida</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people display-4 d-block mb-2"></i>
                                Nadie ha marcado asistencia todavía en ningún bloque.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection