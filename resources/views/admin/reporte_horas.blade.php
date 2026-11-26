@extends('layouts.app')

@section('title', 'Reporte de horas')

@section('content')
@php $max = max(1, $dataReporte->max('total_horas_decimal')); @endphp
<div class="container">
    <div class="page-header">
        <div>
            <h1>Reporte consolidado de horas</h1>
            <p class="subtitle">Horas acumuladas por participante (solo marcaciones con entrada y salida).</p>
        </div>
        <a href="{{ route('admin.reporte.horas.pdf') }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Descargar PDF</a>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header bg-white py-3 px-4">
            <input type="search" class="form-control" placeholder="Buscar por nombre, DNI o UGEL…" aria-label="Buscar participante"
                   oninput="document.querySelectorAll('#tablaHoras tbody tr[data-q]').forEach(tr => tr.hidden = !tr.dataset.q.includes(this.value.toLowerCase()))">
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaHoras">
                <thead>
                    <tr><th class="ps-4">Participante</th><th>UGEL / Cargo</th><th class="text-center">Reuniones</th><th style="min-width:220px">Horas acumuladas</th></tr>
                </thead>
                <tbody>
                    @forelse($dataReporte->sortByDesc('total_horas_decimal') as $item)
                        <tr data-q="{{ Str::lower($item['nombre'].' '.$item['dni'].' '.$item['ugel']) }}">
                            <td class="ps-4">
                                <div class="fw-semibold">{{ $item['nombre'] }}</div>
                                <div class="small text-secondary">DNI {{ $item['dni'] }}</div>
                            </td>
                            <td>
                                <div>{{ $item['ugel'] }}</div>
                                <div class="small text-secondary">{{ $item['cargo'] }}</div>
                            </td>
                            <td class="text-center fw-semibold">{{ $item['total_reuniones'] }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:.5rem" role="progressbar" aria-label="Horas de {{ $item['nombre'] }}">
                                        <div class="progress-bar" style="width: {{ round($item['total_horas_decimal'] / $max * 100) }}%"></div>
                                    </div>
                                    <span class="fw-bold text-nowrap" style="min-width:4.5rem">{{ $item['horas_formateadas'] }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty-state"><i class="bi bi-bar-chart"></i>Sin datos todavía.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
