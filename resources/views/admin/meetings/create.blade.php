@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Crear Nueva Reunión</div>
        <div class="card-body">
            <form action="{{ route('meetings.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Título de la Reunión</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Ubicación (Nombre del lugar)</label>
                    <input type="text" name="lugar" id="lugar" class="form-control" placeholder="Ej: Auditorio Central" required>
                </div>

                <!-- Contenedor del Mapa -->
                <label>Seleccione ubicación en el mapa:</label>
                <div id="map" style="height: 300px; margin-bottom: 20px;"></div>

                <!-- Campos ocultos para coordenadas -->
                <input type="hidden" name="latitud" id="lat">
                <input type="hidden" name="longitud" id="lng">

                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <label>Fecha</label>
                        <input type="date" name="fecha" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Hora Inicio General</label>
                        <input type="time" name="hora_inicio" class="form-control" required>
                    </div>
                </div>

                <!-- CONFIGURACIÓN DE TURNOS -->
                <div class="card bg-light border-0 mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary"><i class="bi bi-sun"></i> TURNO 1 (MAÑANA)</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <small>Rango Entrada (Desde/Hasta)</small>
                                <div class="input-group">
                                    <input type="time" name="entrada_desde" class="form-control">
                                    <input type="time" name="entrada_hasta" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <small>Rango Salida (Desde/Hasta)</small>
                                <div class="input-group">
                                    <input type="time" name="salida_desde" class="form-control">
                                    <input type="time" name="salida_hasta" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!-- Switch para habilitar el Turno Tarde -->
                        <div class="form-check form-switch mb-3 mt-4">
                            <input class="form-check-input" type="checkbox" name="habilitar_tarde" value="1" id="switchTarde" onchange="toggleTarde()">
                            <label class="form-check-label fw-bold text-info" for="switchTarde">¿Habilitar Turno Tarde para esta reunión?</label>
                        </div>

                        <!-- Contenedor del Turno Tarde -->
                        <div id="section_tarde" style="display: none;" class="card bg-light border-info">
                            <div class="card-body">
                                <h6 class="fw-bold text-info"><i class="bi bi-moon-stars"></i> CONFIGURACIÓN TURNO TARDE</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <small>Rango Entrada Tarde</small>
                                        <div class="input-group">
                                            <input type="time" name="entrada_2_desde" class="form-control">
                                            <input type="time" name="entrada_2_hasta" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <small>Rango Salida Tarde</small>
                                        <div class="input-group">
                                            <input type="time" name="salida_2_desde" class="form-control">
                                            <input type="time" name="salida_2_hasta" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="permitir_multiples" value="1" id="multi">
                        <label class="form-check-label" for="multi">Permitir múltiples registros por bloque</label>
                    </div>
                </div-->

                <button type="submit" class="btn btn-success btn-lg w-100">Guardar Reunión</button>

            </form>
        </div>
    </div> 
</div>

<!-- Leaflet CSS y JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // --- SCRIPT DEL MAPA ---
    var map = L.map('map').setView([-9.9306, -76.2422], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    var marker;
    map.on('click', function(e) {
        if (marker) { map.removeLayer(marker); }
        marker = L.marker(e.latlng).addTo(map);
        document.getElementById('lat').value = e.latlng.lat;
        document.getElementById('lng').value = e.latlng.lng;
    });

    // --- SCRIPT PARA MOSTRAR/OCULTAR TURNO TARDE ---
    function toggleTarde() {
        const section = document.getElementById('section_tarde');
        const isChecked = document.getElementById('switchTarde').checked;
        section.style.display = isChecked ? 'block' : 'none';
    }

    // Ejecutar al cargar por si el checkbox viene marcado (por error de validación)
    window.onload = toggleTarde;
</script>
@endsection