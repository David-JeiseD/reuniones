@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row align-items-center g-5 py-lg-5">
        <div class="col-lg-6">
            <span class="badge badge-soft-primary rounded-pill px-3 py-2 mb-3"><i class="bi bi-shield-check me-1"></i> Asistencia verificada por GPS</span>
            <h1 class="display-5 fw-bold mb-3" style="letter-spacing:-.03em">Control de asistencia a reuniones, <span class="text-primary">sin listas de papel.</span></h1>
            <p class="lead text-secondary mb-4">Marca tu entrada y salida desde el celular. El sistema valida que estés en el lugar y en el horario correcto.</p>
            <div class="d-flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-4">Ir a mi panel <i class="bi bi-arrow-right ms-1"></i></a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">Crear cuenta con DNI</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">Iniciar sesión</a>
                @endauth
            </div>
        </div>
        <div class="col-lg-6">
            <div class="row g-3">
                @foreach([
                    ['bi-geo-alt', 'primary', 'Ubicación', 'Solo se puede marcar dentro de 150 m del lugar.'],
                    ['bi-clock', 'warning', 'Ventanas horarias', 'Turnos de mañana y tarde con tardanza automática.'],
                    ['bi-file-earmark-pdf', 'danger', 'Reportes PDF', 'Asistencia por reunión y horas acumuladas.'],
                    ['bi-building', 'success', 'Por UGEL', 'Participantes organizados por cargo y UGEL.'],
                ] as [$icon, $color, $title, $text])
                    <div class="col-sm-6">
                        <div class="card stat-card card-lift h-100">
                            <div class="card-body p-4">
                                <div class="stat-icon badge-soft-{{ $color }} mb-3"><i class="bi {{ $icon }}"></i></div>
                                <h2 class="h6 mb-1">{{ $title }}</h2>
                                <p class="small text-secondary mb-0">{{ $text }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
