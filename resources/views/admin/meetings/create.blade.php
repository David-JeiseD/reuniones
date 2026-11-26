@extends('layouts.app')

@section('title', 'Nueva reunión')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="container" style="max-width: 960px">
    <div class="page-header">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Volver al panel</a>
            <h1 class="mt-1">Nueva reunión</h1>
            <p class="subtitle">Define lugar, fecha y las ventanas en las que se puede marcar.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-1"></i> Revisa los campos marcados.</div>
    @endif

    <form action="{{ route('meetings.store') }}" method="POST" novalidate>
        @csrf
        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="section-title"><span class="badge bg-primary rounded-pill">1</span> Datos generales</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" class="form-control @error('titulo') is-invalid @enderror" placeholder="Ej: Jornada pedagógica regional" required>
                        @error('titulo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="date" id="fecha" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" class="form-control @error('fecha') is-invalid @enderror" required>
                        @error('fecha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="hora_inicio" class="form-label">Hora de inicio</label>
                        <input type="time" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio') }}" class="form-control @error('hora_inicio') is-invalid @enderror" required>
                        <div class="form-text">Se considera tardanza 15 min después.</div>
                        @error('hora_inicio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="section-title"><span class="badge bg-primary rounded-pill">2</span> Ubicación</h2>
                <label for="lugar" class="form-label">Nombre del lugar</label>
                <input type="text" id="lugar" name="lugar" value="{{ old('lugar') }}" class="form-control mb-3 @error('lugar') is-invalid @enderror" placeholder="Ej: Auditorio Central" required>
                @error('lugar')<div class="invalid-feedback mb-3">{{ $message }}</div>@enderror

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small text-secondary">Haz clic en el mapa para fijar el punto. El círculo muestra el radio permitido (150 m).</span>
                    <button type="button" class="btn btn-sm btn-outline-primary text-nowrap" id="btnMiUbicacion"><i class="bi bi-crosshair me-1"></i> Mi ubicación</button>
                </div>
                <div id="map" style="height: 340px" class="border @error('latitud') border-danger border-2 @enderror"></div>
                <input type="hidden" name="latitud" id="lat" value="{{ old('latitud') }}">
                <input type="hidden" name="longitud" id="lng" value="{{ old('longitud') }}">
                <div class="small mt-2 {{ $errors->has('latitud') ? 'text-danger fw-semibold' : 'text-secondary' }}" id="coordsLabel">
                    {{ $errors->has('latitud') ? 'Selecciona un punto en el mapa.' : 'Sin punto seleccionado' }}
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="section-title"><span class="badge bg-primary rounded-pill">3</span> Ventanas de marcación</h2>

                <div class="shift mb-3">
                    <span class="shift-title"><i class="bi bi-sun text-warning"></i> Turno mañana</span>
                    <div class="row g-3">
                        <div class="col-md-6">@include('admin.meetings._rango', ['label' => 'Entrada', 'desde' => 'entrada_desde', 'hasta' => 'entrada_hasta'])</div>
                        <div class="col-md-6">@include('admin.meetings._rango', ['label' => 'Salida', 'desde' => 'salida_desde', 'hasta' => 'salida_hasta'])</div>
                    </div>
                </div>

                <div class="form-check form-switch my-3">
                    <input class="form-check-input" type="checkbox" role="switch" name="habilitar_tarde" value="1" id="switchTarde" @checked(old('habilitar_tarde'))>
                    <label class="form-check-label fw-semibold" for="switchTarde">Habilitar turno tarde</label>
                </div>

                <div class="shift" id="sectionTarde" @if(!old('habilitar_tarde')) hidden @endif>
                    <span class="shift-title"><i class="bi bi-moon-stars text-info"></i> Turno tarde</span>
                    <div class="row g-3">
                        <div class="col-md-6">@include('admin.meetings._rango', ['label' => 'Entrada', 'desde' => 'entrada_2_desde', 'hasta' => 'entrada_2_hasta'])</div>
                        <div class="col-md-6">@include('admin.meetings._rango', ['label' => 'Salida', 'desde' => 'salida_2_desde', 'hasta' => 'salida_2_hasta'])</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg px-4"><i class="bi bi-check2 me-1"></i> Guardar reunión</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
    const lat = document.getElementById('lat'), lng = document.getElementById('lng'), label = document.getElementById('coordsLabel');
    const inicial = lat.value ? [+lat.value, +lng.value] : [-9.9306, -76.2422];
    const map = L.map('map', { scrollWheelZoom: false }).setView(inicial, lat.value ? 17 : 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);

    let marker, circle;
    function fijar(latlng) {
        marker ? marker.setLatLng(latlng) : marker = L.marker(latlng).addTo(map);
        circle ? circle.setLatLng(latlng) : circle = L.circle(latlng, { radius: 150, color: '#1d4ed8', fillOpacity: .12 }).addTo(map);
        lat.value = latlng.lat.toFixed(7);
        lng.value = latlng.lng.toFixed(7);
        label.className = 'small mt-2 text-success fw-semibold';
        label.innerHTML = '<i class="bi bi-check-circle me-1"></i>' + lat.value + ', ' + lng.value;
    }
    if (lat.value) fijar(L.latLng(inicial));
    map.on('click', e => fijar(e.latlng));

    document.getElementById('btnMiUbicacion').addEventListener('click', () => {
        navigator.geolocation?.getCurrentPosition(
            ({ coords }) => { const p = L.latLng(coords.latitude, coords.longitude); fijar(p); map.setView(p, 17); },
            () => Swal.fire('Sin ubicación', 'No se pudo obtener tu ubicación.', 'warning')
        );
    });

    const sw = document.getElementById('switchTarde'), tarde = document.getElementById('sectionTarde');
    sw.addEventListener('change', () => tarde.hidden = !sw.checked);
})();
</script>
@endpush
