@extends('layouts.app')

@section('title', 'Asistencia · '.$meeting->titulo)

@section('content')
@php
    $completas = $asistencias->whereNotNull('salida')->count();
    $tardanzas = $asistencias->where('estado', 'Tardanza')->count();
@endphp
<div class="container">
    <div class="page-header">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Volver al panel</a>
            <h1 class="mt-1">{{ $meeting->titulo }}</h1>
            <p class="subtitle">
                <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($meeting->fecha)->format('d/m/Y') }}
                <span class="mx-2">·</span><i class="bi bi-geo-alt me-1"></i>{{ $meeting->lugar }}
            </p>
        </div>
        <a href="{{ route('admin.meetings.pdf', $meeting->id) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Descargar PDF</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach([['Marcaciones', $asistencias->count(), 'primary'], ['Con salida', $completas, 'success'], ['Tardanzas', $tardanzas, 'warning']] as [$l, $v, $c])
            <div class="col-4">
                <div class="card stat-card"><div class="card-body">
                    <div class="stat-value text-{{ $c }}">{{ $v }}</div>
                    <div class="stat-label">{{ $l }}</div>
                </div></div>
            </div>
        @endforeach
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th class="ps-4">Participante</th><th>Cargo / UGEL</th><th class="text-center">Turno</th><th>Entrada</th><th>Salida</th><th>Permanencia</th></tr>
                </thead>
                <tbody>
                    @forelse($asistencias as $as)
                        @php
                            $in = \Carbon\Carbon::parse($as->entrada);
                            $out = $as->salida ? \Carbon\Carbon::parse($as->salida) : null;
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $as->user->avatar_url }}" class="avatar avatar-md" alt="">
                                    <div>
                                        <div class="fw-semibold">{{ $as->user->name }}</div>
                                        <div class="small text-secondary">DNI {{ $as->user->dni }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $as->user->cargo ?? '—' }}</div>
                                <div class="small text-secondary">{{ $as->user->ugel->nombre ?? 'Sin UGEL' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $as->bloque === 'Tarde' ? 'badge-soft-info' : 'badge-soft-warning' }}">
                                    <i class="bi {{ $as->bloque === 'Tarde' ? 'bi-moon-stars' : 'bi-sun' }}"></i> {{ $as->bloque }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $in->format('h:i A') }}</div>
                                <span class="badge {{ $as->estado === 'Tardanza' ? 'badge-soft-danger' : 'badge-soft-success' }}">{{ $as->estado }}</span>
                            </td>
                            <td>
                                @if($out)
                                    <span class="fw-semibold">{{ $out->format('h:i A') }}</span>
                                @else
                                    <span class="small text-secondary fst-italic">Sin salida</span>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ $out ? floor($in->diffInMinutes($out) / 60).'h '.((int) $in->diffInMinutes($out) % 60).'m' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="bi bi-people"></i>Nadie ha marcado asistencia todavía.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
