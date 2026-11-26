@extends('layouts.app')

@section('title', 'Panel')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>Panel de administración</h1>
            <p class="subtitle">Gestiona reuniones y revisa la asistencia en tiempo real.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ugels.index') }}" class="btn btn-outline-secondary"><i class="bi bi-building me-1"></i> UGELs</a>
            <a href="{{ route('meetings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Nueva reunión</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @foreach([
            ['Usuarios registrados', $totalUsuarios, 'bi-people', 'primary'],
            ['Reuniones creadas', $totalReuniones, 'bi-calendar3', 'success'],
            ['Marcaciones hoy', $asistenciasHoy, 'bi-fingerprint', 'warning'],
        ] as [$label, $value, $icon, $color])
            <div class="col-md-4">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon badge-soft-{{ $color }}"><i class="bi {{ $icon }}"></i></div>
                        <div>
                            <div class="stat-value">{{ $value }}</div>
                            <div class="stat-label">{{ $label }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card overflow-hidden">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
            <strong>Reuniones</strong>
            <input type="search" class="form-control form-control-sm w-auto" placeholder="Buscar…" aria-label="Buscar reunión"
                   oninput="document.querySelectorAll('#tablaReuniones tbody tr[data-q]').forEach(tr => tr.hidden = !tr.dataset.q.includes(this.value.toLowerCase()))">
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaReuniones">
                <thead>
                    <tr><th class="ps-4">Fecha</th><th>Reunión</th><th>Turnos</th><th class="text-center">Marcaciones</th><th class="text-end pe-4">Acciones</th></tr>
                </thead>
                <tbody>
                    @forelse($reuniones as $m)
                        @php $f = \Carbon\Carbon::parse($m->fecha); @endphp
                        <tr data-q="{{ Str::lower($m->titulo.' '.$m->lugar) }}">
                            <td class="ps-4 text-nowrap">
                                <div class="fw-semibold">{{ $f->format('d/m/Y') }}</div>
                                @if($f->isToday())
                                    <span class="badge badge-soft-success"><span class="pulse-dot me-1"></span>Hoy</span>
                                @elseif($f->isFuture())
                                    <span class="badge badge-soft-primary">Programada</span>
                                @else
                                    <span class="badge bg-light text-secondary">Finalizada</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $m->titulo }}</div>
                                <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>{{ $m->lugar }}</div>
                            </td>
                            <td class="small text-secondary">
                                <i class="bi bi-sun"></i> Mañana
                                @if($m->habilitar_tarde) <br><i class="bi bi-moon-stars"></i> Tarde @endif
                            </td>
                            <td class="text-center"><span class="badge badge-soft-primary fs-6">{{ $m->attendances_count }}</span></td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.meetings.asistencias', $m->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-list-check me-1"></i> Asistencia</a>
                                <a href="{{ route('admin.meetings.pdf', $m->id) }}" class="btn btn-sm btn-outline-danger" title="Descargar PDF" aria-label="Descargar PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state"><i class="bi bi-calendar-plus"></i>Aún no hay reuniones. Crea la primera.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
