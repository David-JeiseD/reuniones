@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Reporte Consolidado de Horas</h3>
        <a href="{{ route('admin.reporte.horas.pdf') }}" class="btn btn-danger">
            <i class="bi bi-file-pdf"></i> Descargar PDF Consolidado
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>DNI</th>
                        <th>Usuario</th>
                        <th>UGEL / Cargo</th>
                        <th class="text-center">Reuniones Asistidas</th>
                        <th class="text-center">Total Horas Acumuladas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dataReporte as $item)
                    <tr>
                        <td>{{ $item['dni'] }}</td>
                        <td class="fw-bold">{{ $item['nombre'] }}</td>
                        <td>
                            <small class="d-block">{{ $item['cargo'] }}</small>
                            <span class="badge bg-light text-dark border">{{ $item['ugel'] }}</span>
                        </td>
                        <td class="text-center">{{ $item['total_reuniones'] }}</td>
                        <td class="text-center">
                            <span class="badge bg-primary fs-6">{{ $item['horas_formateadas'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection