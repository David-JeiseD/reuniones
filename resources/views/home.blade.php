@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
@php
    $hm = fn ($t) => $t ? \Carbon\Carbon::parse($t)->format('H:i') : '--:--';
    $horaActual = now()->format('H:i:s');
@endphp
<div class="container">
    {{-- Saludo --}}
    <div class="hero mb-5">
        <div class="row align-items-center g-3 position-relative" style="z-index:1">
            <div class="col-md">
                <p class="mb-1 opacity-75">{{ ucfirst(now()->isoFormat('dddd, D [de] MMMM')) }}</p>
                <h1 class="h3 mb-1">Hola, {{ Str::words(auth()->user()->name, 1, '') }} 👋</h1>
                <p class="mb-0 opacity-75">
                    @if($reunionesHoy->count())
                        Tienes {{ $reunionesHoy->count() }} {{ $reunionesHoy->count() === 1 ? 'reunión' : 'reuniones' }} hoy. Recuerda activar tu GPS para marcar.
                    @else
                        No tienes reuniones programadas para hoy.
                    @endif
                </p>
            </div>
            <div class="col-md-auto text-md-end">
                <div class="hero-clock" id="reloj">{{ now()->format('H:i:s') }}</div>
                <small class="opacity-75">Hora del servidor</small>
            </div>
        </div>
    </div>

    {{-- Reuniones de hoy --}}
    <h2 class="section-title"><i class="bi bi-calendar-check"></i> Reuniones de hoy</h2>
    <div class="row g-4 mb-5">
        @forelse($reunionesHoy as $r)
            @php
                $turnos = [['bloque' => 'Mañana', 'icon' => 'bi-sun', 'ed' => $r->entrada_desde, 'eh' => $r->entrada_hasta, 'sd' => $r->salida_desde, 'sh' => $r->salida_hasta]];
                if ($r->habilitar_tarde) {
                    $turnos[] = ['bloque' => 'Tarde', 'icon' => 'bi-moon-stars', 'ed' => $r->entrada_2_desde, 'eh' => $r->entrada_2_hasta, 'sd' => $r->salida_2_desde, 'sh' => $r->salida_2_hasta];
                }
            @endphp
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                            <div>
                                <h3 class="h5 mb-1">{{ $r->titulo }}</h3>
                                <div class="text-secondary small">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $r->lugar }}
                                    <span class="mx-2">·</span>
                                    <i class="bi bi-clock me-1"></i>Inicia {{ $hm($r->hora_inicio) }}
                                </div>
                            </div>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $r->latitud }},{{ $r->longitud }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="bi bi-map me-1"></i> Cómo llegar
                            </a>
                        </div>

                        <div class="row g-3">
                            @foreach($turnos as $t)
                                @php
                                    $a = $asistenciasHoy->where('meeting_id', $r->id)->where('bloque', $t['bloque'])->first();
                                    $entradaAbierta = $t['ed'] && $t['eh'] && $horaActual >= $t['ed'] && $horaActual <= $t['eh'];
                                    $salidaAbierta = $t['sd'] && $t['sh'] && $horaActual >= $t['sd'] && $horaActual <= $t['sh'];
                                    $estado = !$a ? ($entradaAbierta ? 'is-open' : '') : ($a->salida ? 'is-done' : ($salidaAbierta ? 'is-open' : ''));
                                @endphp
                                <div class="col-md-{{ count($turnos) > 1 ? 6 : 12 }}">
                                    <div class="shift {{ $estado }}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="shift-title"><i class="bi {{ $t['icon'] }}"></i> Turno {{ count($turnos) > 1 ? $t['bloque'] : 'único' }}</span>
                                            @if($a && $a->salida)
                                                <span class="badge badge-soft-primary"><i class="bi bi-check2-all"></i> Completo</span>
                                            @elseif($a)
                                                <span class="badge {{ $a->estado === 'Tardanza' ? 'badge-soft-warning' : 'badge-soft-success' }}">{{ $a->estado }}</span>
                                            @elseif($entradaAbierta)
                                                <span class="badge badge-soft-success"><span class="pulse-dot me-1"></span> Abierto</span>
                                            @endif
                                        </div>
                                        <div class="shift-window d-flex flex-wrap gap-3">
                                            <span><i class="bi bi-box-arrow-in-right me-1"></i>Entrada {{ $hm($t['ed']) }} – {{ $hm($t['eh']) }}</span>
                                            <span><i class="bi bi-box-arrow-right me-1"></i>Salida {{ $hm($t['sd']) }} – {{ $hm($t['sh']) }}</span>
                                        </div>

                                        @if(!$a)
                                            @if($entradaAbierta)
                                                <button onclick="marcar('entrada', {{ $r->id }}, this)" class="btn btn-success btn-lg w-100"><i class="bi bi-fingerprint me-1"></i> Marcar entrada</button>
                                            @else
                                                <button class="btn btn-light w-100 text-secondary" disabled><i class="bi bi-lock me-1"></i> Entrada {{ $horaActual < ($t['ed'] ?? '') ? 'aún no disponible' : 'cerrada' }}</button>
                                            @endif
                                        @elseif(!$a->salida)
                                            <div class="small">Ingresaste a las <strong>{{ \Carbon\Carbon::parse($a->entrada)->format('h:i A') }}</strong></div>
                                            @if($salidaAbierta)
                                                <button onclick="marcar('salida', {{ $r->id }}, this)" class="btn btn-danger btn-lg w-100"><i class="bi bi-door-open me-1"></i> Marcar salida</button>
                                            @else
                                                <button class="btn btn-light w-100 text-secondary" disabled><i class="bi bi-hourglass-split me-1"></i> Salida fuera de horario</button>
                                            @endif
                                        @else
                                            <div class="small text-secondary">
                                                {{ \Carbon\Carbon::parse($a->entrada)->format('h:i A') }} → {{ \Carbon\Carbon::parse($a->salida)->format('h:i A') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card"><div class="empty-state"><i class="bi bi-cup-hot"></i>No hay reuniones programadas para hoy.</div></div>
            </div>
        @endforelse
    </div>

    <div class="row g-4">
        {{-- Próximas reuniones --}}
        <div class="col-lg-5">
            <h2 class="section-title"><i class="bi bi-calendar-event"></i> Próximas reuniones</h2>
            <div class="d-flex flex-column gap-3">
                @forelse($proximasReuniones as $p)
                    @php $f = \Carbon\Carbon::parse($p->fecha); @endphp
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $p->latitud }},{{ $p->longitud }}" target="_blank" rel="noopener" class="card card-lift text-decoration-none text-body">
                        <div class="card-body d-flex gap-3 align-items-center">
                            <div class="date-chip">
                                <div class="day">{{ $f->format('d') }}</div>
                                <div class="month">{{ $f->isoFormat('MMM') }}</div>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold text-truncate">{{ $p->titulo }}</div>
                                <div class="small text-secondary text-truncate"><i class="bi bi-geo-alt me-1"></i>{{ $p->lugar }}</div>
                            </div>
                            <div class="text-end small">
                                <div class="fw-semibold">{{ $hm($p->hora_inicio) }}</div>
                                <div class="text-secondary">{{ $f->diffForHumans(now()->startOfDay(), ['syntax' => \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW]) }}</div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="card"><div class="empty-state"><i class="bi bi-calendar2-x"></i>Sin reuniones próximas.</div></div>
                @endforelse
            </div>
        </div>

        {{-- Historial --}}
        <div class="col-lg-7">
            <h2 class="section-title"><i class="bi bi-clock-history"></i> Mi historial</h2>
            <div class="card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th>Reunión</th><th>Fecha</th><th>Horario</th><th>Estado</th></tr>
                        </thead>
                        <tbody>
                            @forelse($miHistorial as $h)
                                <tr>
                                    <td class="fw-semibold">{{ $h->meeting->titulo }}</td>
                                    <td class="text-nowrap">
                                        {{ \Carbon\Carbon::parse($h->meeting->fecha)->format('d/m/Y') }}
                                        <div class="small text-secondary">{{ $h->bloque }}</div>
                                    </td>
                                    <td class="small text-nowrap">
                                        {{ \Carbon\Carbon::parse($h->entrada)->format('H:i') }}
                                        – {{ $h->salida ? \Carbon\Carbon::parse($h->salida)->format('H:i') : '…' }}
                                    </td>
                                    <td><span class="badge {{ $h->estado === 'Presente' ? 'badge-soft-success' : 'badge-soft-warning' }}">{{ $h->estado }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4"><div class="empty-state py-4"><i class="bi bi-journal"></i>Aún no tienes registros de asistencia.</div></td></tr>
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
// Reloj en vivo, sincronizado con la hora del servidor (los turnos se validan con ella)
(() => {
    const el = document.getElementById('reloj');
    const offset = {{ now()->getTimestampMs() }} - Date.now();
    setInterval(() => {
        el.textContent = new Date(Date.now() + offset).toLocaleTimeString('es-PE', { hour12: false, timeZone: @json(config('app.timezone')) });
    }, 1000);
})();

function marcar(tipo, meetingId, btn) {
    if (!navigator.geolocation) {
        return Swal.fire('Sin GPS', 'Tu navegador no soporta geolocalización.', 'error');
    }
    btn.disabled = true; // evita doble clic mientras se procesa

    Swal.fire({
        title: 'Detectando ubicación…',
        text: 'Mantén el GPS activado',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading(),
    });

    navigator.geolocation.getCurrentPosition(
        ({ coords }) => {
            fetch(tipo === 'entrada' ? @json(route('asistencia.entrada')) : @json(route('asistencia.salida')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ meeting_id: meetingId, latitud: coords.latitude, longitud: coords.longitude }),
            })
            .then(r => r.json().catch(() => ({ message: 'Respuesta inválida del servidor (' + r.status + ').' })))
            .then(data => {
                if (data.success) {
                    Swal.fire({ title: '¡Listo!', text: data.message, icon: 'success', confirmButtonColor: '#1d4ed8' })
                        .then(() => location.reload());
                } else {
                    btn.disabled = false;
                    Swal.fire({ title: 'No se pudo marcar', text: data.message || 'Inténtalo nuevamente.', icon: 'error', confirmButtonColor: '#1d4ed8' });
                }
            })
            .catch(() => {
                btn.disabled = false;
                Swal.fire('Sin conexión', 'No se pudo conectar con el servidor.', 'error');
            });
        },
        (error) => {
            btn.disabled = false;
            const msgs = {
                1: 'Debes permitir el acceso a tu ubicación para marcar.',
                2: 'No se pudo determinar tu ubicación (señal débil).',
                3: 'Se agotó el tiempo de espera del GPS.',
            };
            Swal.fire('Fallo de GPS', msgs[error.code] || 'Error desconocido al obtener ubicación.', 'error');
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
}
</script>
@endpush
