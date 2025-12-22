<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Consolidado de Horas</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #f2f2f2; border: 1px solid #000; padding: 8px; text-transform: uppercase; }
        td { border: 1px solid #ccc; padding: 8px; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 9px; border-top: 1px solid #ccc; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE CONSOLIDADO DE HORAS ACUMULADAS</h1>
        <p>Este reporte muestra el total de tiempo efectivo registrado por cada usuario en el sistema.</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>DNI</th>
                <th>Nombre del Usuario</th>
                <th>Cargo / UGEL</th>
                <th class="text-center">Reuniones</th>
                <th class="text-center">Total Horas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataReporte as $item)
            <tr>
                <td>{{ $item['dni'] }}</td>
                <td class="fw-bold">{{ $item['nombre'] }}</td>
                <td>{{ $item['cargo'] }} / {{ $item['ugel'] }}</td>
                <td class="text-center">{{ $item['total_reuniones'] }}</td>
                <td class="text-center fw-bold">{{ $item['horas_formateadas'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generado por Administración el {{ now()->format('d/m/Y H:i A') }}
    </div>
</body>
</html>