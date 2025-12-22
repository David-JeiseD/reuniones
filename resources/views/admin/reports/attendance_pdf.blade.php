<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Asistencia - {{ $meeting->titulo }}</title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; color: #000; }
        .header h2 { margin: 5px 0; font-size: 14px; color: #555; }
        
        .info-reunion { margin-bottom: 20px; width: 100%; }
        .info-reunion td { padding: 3px 0; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #333; color: #ffffff; padding: 8px; text-align: left; text-transform: uppercase; border: 1px solid #333; }
        td { border: 1px solid #ccc; padding: 7px; vertical-align: middle; }
        
        /* Zebra striping */
        tr:nth-child(even) { background-color: #f9f9f9; }

        .badge { padding: 3px 6px; border-radius: 4px; font-weight: bold; font-size: 9px; }
        .tardanza { background-color: #f8d7da; color: #721c24; }
        .presente { background-color: #d4edda; color: #155724; }
        .bloque-m { color: #856404; background-color: #fff3cd; }
        .bloque-t { color: #0c5460; background-color: #d1ecf1; }

        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 8px; color: #777; border-top: 1px solid #ccc; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE OFICIAL DE ASISTENCIA</h1>
        <h2>SISTEMA DE GESTIÓN DE REUNIONES</h2>
    </div>

    <table class="info-reunion">
        <tr>
            <td width="15%"><strong>REUNIÓN:</strong></td>
            <td width="40%">{{ $meeting->titulo }}</td>
            <td width="15%"><strong>FECHA:</strong></td>
            <td width="30%">{{ \Carbon\Carbon::parse($meeting->fecha)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>LUGAR:</strong></td>
            <td>{{ $meeting->lugar }}</td>
            <td><strong>HORA INICIO:</strong></td>
            <td>{{ \Carbon\Carbon::parse($meeting->hora_inicio)->format('h:i A') }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="10%">DNI</th>
                <th width="25%">Nombre y Apellidos</th>
                <th width="15%">Cargo / UGEL</th>
                <th width="10%">Bloque</th>
                <th width="12%">Entrada</th>
                <th width="12%">Salida</th>
                <th width="16%">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($asistencias as $as)
            <tr>
                <td><strong>{{ $as->user->dni }}</strong></td>
                <td>{{ $as->user->name }}</td>
                <td>
                    {{ $as->user->cargo }}<br>
                    <small style="color: #666;">{{ $as->user->ugel->nombre ?? 'N/A' }}</small>
                </td>
                <td style="text-align: center;">
                    <span class="badge {{ $as->bloque == 'Mañana' ? 'bloque-m' : 'bloque-t' }}">
                        {{ $as->bloque }}
                    </span>
                </td>
                <td style="color: #155724;">{{ \Carbon\Carbon::parse($as->entrada)->format('h:i A') }}</td>
                <td style="color: #721c24;">
                    {{ $as->salida ? \Carbon\Carbon::parse($as->salida)->format('h:i A') : '---' }}
                </td>
                <td style="text-align: center;">
                    <span class="badge {{ $as->estado == 'Tardanza' ? 'tardanza' : 'presente' }}">
                        {{ strtoupper($as->estado) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generado por el Sistema de Gestión de Reuniones el {{ now()->format('d/m/Y \a \l\a\s H:i:s') }}
    </div>
</body>
</html>