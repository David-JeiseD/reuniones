@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <!-- SECCIÓN: REUNIÓN DE HOY -->
        <div class="col-md-10 mb-5">
            <h4 class="mb-4 text-primary border-bottom pb-2">
                <i class="bi bi-calendar-check"></i> Reuniones de Hoy ({{ now()->format('d/m/Y') }})
            </h4>
            
            <div class="row">
                @forelse($reunionesHoy as $r)
                @php 
                    $asistenciasDeEstaReunion = $asistenciasHoy->where('meeting_id', $r->id);
                    $asistenciaM = $asistenciasDeEstaReunion->where('bloque', 'Mañana')->first();
                    $asistenciaT = $asistenciasDeEstaReunion->where('bloque', 'Tarde')->first();
                    $horaActual = now()->format('H:i:s');
                @endphp

                <div class="col-md-12 mb-4"> <!-- Cambiado a col-12 para mejor ancho -->
                    <div class="card shadow-lg border-0 h-100">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                            <div>
                                <h5 class="fw-bold mb-0 text-primary">{{ $r->titulo }}</h5>
                                <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $r->lugar }}</small>
                            </div>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $r->latitud }},{{ $r->longitud }}" 
                            target="_blank" class="btn btn-sm btn-outline-danger rounded-pill">
                                <i class="bi bi-geo-alt-fill"></i> Ver en Maps
                            </a>
                        </div>
                        
                        <div class="card-body">
                            @if($r->habilitar_tarde)
                                {{-- SI TIENE TURNO TARDE: MOSTRAR DOS COLUMNAS --}}
                                <div class="row text-center">
                                    <!-- TURNO MAÑANA -->
                                    <div class="col-6 border-end">
                                        <p class="fw-bold mb-2 text-secondary"><i class="bi bi-sun"></i> TURNO MAÑANA</p>
                                        <small class="d-block text-muted mb-2">
                                            Entrada: {{ \Carbon\Carbon::parse($r->entrada_desde)->format('H:i') }} - {{ \Carbon\Carbon::parse($r->entrada_hasta)->format('H:i') }}
                                        </small>

                                        @if(!$asistenciaM)
                                            @if($horaActual >= $r->entrada_desde && $horaActual <= $r->entrada_hasta)
                                                <button onclick="obtenerUbicacion('entrada', {{ $r->id }})" class="btn btn-success w-100 py-2 shadow-sm">ENTRADA</button>
                                            @else
                                                <button class="btn btn-outline-secondary w-100 py-2" disabled>Cerrado</button>
                                            @endif
                                        @elseif($asistenciaM && !$asistenciaM->salida)
                                            <div class="badge bg-light text-primary mb-2 border w-100 p-2">Entró: {{ \Carbon\Carbon::parse($asistenciaM->entrada)->format('H:i A') }}</div>
                                            @if($horaActual >= $r->salida_desde && $horaActual <= $r->salida_hasta)
                                                <button onclick="obtenerUbicacion('salida', {{ $r->id }})" class="btn btn-danger w-100 py-2 shadow-sm">SALIDA</button>
                                            @else
                                                <button class="btn btn-outline-secondary w-100 py-2" disabled>Fuera de Rango</button>
                                            @endif
                                        @else
                                            <div class="alert alert-success py-2 mb-0">Completo</div>
                                        @endif
                                    </div>

                                    <!-- TURNO TARDE -->
                                    <div class="col-6">
                                        <p class="fw-bold mb-2 text-secondary"><i class="bi bi-moon-stars"></i> TURNO TARDE</p>
                                        <small class="d-block text-muted mb-2">
                                            Entrada: {{ \Carbon\Carbon::parse($r->entrada_2_desde)->format('H:i') }} - {{ \Carbon\Carbon::parse($r->entrada_2_hasta)->format('H:i') }}
                                        </small>

                                        @if(!$asistenciaT)
                                            @if($horaActual >= $r->entrada_2_desde && $horaActual <= $r->entrada_2_hasta)
                                                <button onclick="obtenerUbicacion('entrada', {{ $r->id }})" class="btn btn-success w-100 py-2 shadow-sm">ENTRADA</button>
                                            @else
                                                <button class="btn btn-outline-secondary w-100 py-2" disabled>Cerrado</button>
                                            @endif
                                        @elseif($asistenciaT && !$asistenciaT->salida)
                                            <div class="badge bg-light text-primary mb-2 border w-100 p-2">Entró: {{ \Carbon\Carbon::parse($asistenciaT->entrada)->format('H:i A') }}</div>
                                            @if($horaActual >= $r->salida_2_desde && $horaActual <= $r->salida_2_hasta)
                                                <button onclick="obtenerUbicacion('salida', {{ $r->id }})" class="btn btn-danger w-100 py-2 shadow-sm">SALIDA</button>
                                            @else
                                                <button class="btn btn-outline-secondary w-100 py-2" disabled>Fuera de Rango</button>
                                            @endif
                                        @else
                                            <div class="alert alert-success py-2 mb-0">Completo</div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                {{-- SI NO TIENE TURNO TARDE: MOSTRAR UNA SOLA COLUMNA CENTRADA --}}
                                <div class="text-center mx-auto" style="max-width: 400px;">
                                    <p class="fw-bold mb-2 text-secondary"><i class="bi bi-clock-history"></i> TURNO ÚNICO</p>
                                    <small class="d-block text-muted mb-2">
                                        Rango de Entrada: {{ \Carbon\Carbon::parse($r->entrada_desde)->format('H:i') }} - {{ \Carbon\Carbon::parse($r->entrada_hasta)->format('H:i') }}
                                    </small>

                                    @if(!$asistenciaM)
                                        @if($horaActual >= $r->entrada_desde && $horaActual <= $r->entrada_hasta)
                                            <button onclick="obtenerUbicacion('entrada', {{ $r->id }})" class="btn btn-success btn-lg w-100 py-3 shadow-sm">MARCAR ENTRADA</button>
                                        @else
                                            <div class="alert alert-warning">El proceso de entrada no está activo.</div>
                                        @endif
                                    @elseif($asistenciaM && !$asistenciaM->salida)
                                        <div class="alert alert-info py-2">Ingresaste a las: <strong>{{ \Carbon\Carbon::parse($asistenciaM->entrada)->format('H:i A') }}</strong></div>
                                        @if($horaActual >= $r->salida_desde && $horaActual <= $r->salida_hasta)
                                            <button onclick="obtenerUbicacion('salida', {{ $r->id }})" class="btn btn-danger btn-lg w-100 py-3 shadow-sm">MARCAR SALIDA</button>
                                        @else
                                            <button class="btn btn-outline-secondary w-100" disabled>Salida fuera de horario</button>
                                        @endif
                                    @else
                                        <div class="alert alert-success"><i class="bi bi-check-circle"></i> Asistencia finalizada con éxito</div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                    <div class="col-md-12 text-center">
                        <div class="alert alert-light border shadow-sm">No hay reuniones programadas para hoy.</div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SECCIÓN: PRÓXIMAS REUNIONES -->
        <div class="col-md-10 mb-5">
            <h4 class="mb-4 border-bottom pb-2 text-secondary"><i class="bi bi-calendar-event"></i> Calendario de Próximas Reuniones</h4>
            <div class="row">
                @forelse($proximasReuniones as $p)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-warning text-dark px-3 py-2">
                                        {{ \Carbon\Carbon::parse($p->fecha)->isoFormat('LL') }}
                                    </span>
                                    <small class="text-muted fw-bold">
                                        {{ \Carbon\Carbon::parse($p->hora_inicio)->format('H:i A') }}
                                    </small>
                                </div>
                                <h5 class="card-title fw-bold text-dark">{{ $p->titulo }}</h5>
                                <p class="card-text text-muted small">
                                    <i class="bi bi-geo-alt text-danger"></i> {{ $p->lugar }}
                                </p>
                            </div>
                            <div class="card-footer bg-white border-0 pb-3">
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $p->latitud }},{{ $p->longitud }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-outline-primary w-100 rounded-pill">
                                    Ver ubicación en mapa
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-3">
                        <p class="text-muted italic">No hay más reuniones programadas próximamente.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SECCIÓN: MI HISTORIAL -->
        <div class="col-md-10 mb-5">
            <h4 class="mb-3 text-secondary border-bottom pb-2"><i class="bi bi-clock-history"></i> Mi Historial de Asistencias</h4>
            <div class="table-responsive bg-white shadow-sm rounded">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Reunión</th>
                            <th>Fecha</th>
                            <th>Entrada</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($miHistorial as $h)
                        <tr>
                            <td>{{ $h->meeting->titulo }}</td>
                            <td>{{ \Carbon\Carbon::parse($h->meeting->fecha)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($h->entrada)->format('H:i A') }}</td>
                            <td>
                                @if($h->estado == 'Presente')
                                    <span class="badge bg-success">Presente</span>
                                @else
                                    <span class="badge bg-warning text-dark">Tardanza</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Aún no tienes registros de asistencia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Función para marcar asistencia con GPS
 * @param {string} tipo - 'entrada' o 'salida'
 * @param {number} meetingId - El ID de la reunión específica
 */
function obtenerUbicacion(tipo, meetingId) {
    if (!navigator.geolocation) {
        Swal.fire('Error', 'Tu navegador no soporta geolocalización', 'error');
        return;
    }

    // Configuración para que el GPS sea más rápido y preciso
    const gpsOptions = {
        enableHighAccuracy: true, // Forzar uso de GPS real
        timeout: 10000,           // Esperar máximo 10 segundos
        maximumAge: 0             // No usar ubicaciones viejas guardadas en caché
    };

    Swal.fire({
        title: 'Detectando ubicación...',
        text: 'Por favor espera, estamos conectando con el GPS',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    navigator.geolocation.getCurrentPosition(
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            // Decidir a qué ruta enviar los datos
            const url = tipo === 'entrada' ? "{{ route('asistencia.entrada') }}" : "{{ route('asistencia.salida') }}";

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    meeting_id: meetingId, // <--- Ahora usamos el ID que viene por parámetro
                    latitud: lat,
                    longitud: lng
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '¡Logrado!',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload(); 
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                console.error(error);
                Swal.fire('Error', 'Hubo un fallo al conectar con el servidor', 'error');
            });
        },
        (error) => {
            let msg = 'Error desconocido al obtener ubicación';
            if(error.code === 1) msg = 'Debes permitir el acceso al GPS para marcar.';
            if(error.code === 2) msg = 'No se pudo determinar la ubicación (señal débil).';
            if(error.code === 3) msg = 'Se agotó el tiempo de espera para el GPS.';
            
            Swal.fire('Fallo de GPS', msg, 'error');
        },
        gpsOptions
    );
}
</script>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .badge { font-size: 0.9em; }
</style>
@endsection