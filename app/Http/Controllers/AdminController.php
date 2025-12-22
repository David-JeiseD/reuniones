<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meeting;
use App\Models\Attendance;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // Contamos a todos los usuarios registrados sin filtrar por rol
        $totalUsuarios = User::count(); 
        $totalReuniones = Meeting::count();
        $reuniones = Meeting::orderBy('fecha', 'desc')->get();
        
        return view('admin.dashboard', compact('totalUsuarios', 'totalReuniones', 'reuniones'));
    }

    public function verAsistencias(Meeting $meeting)
    {
        $asistencias = Attendance::where('meeting_id', $meeting->id)
            ->with(['user.ugel'])
            ->orderBy('bloque', 'asc') 
            ->orderBy('entrada', 'asc') 
            ->get();

        return view('admin.asistencias', compact('meeting', 'asistencias'));
    }

    public function historialGeneral() 
    {
        $asistencias = Attendance::with(['user', 'meeting'])->orderBy('created_at', 'desc')->get();
        return view('admin.historial_general', compact('asistencias'));
    }

    public function generarPDF(Meeting $meeting)
    {
        $asistencias = Attendance::where('meeting_id', $meeting->id)
                                ->with(['user.ugel'])
                                ->orderBy('bloque', 'asc')
                                ->get();

        $pdf = Pdf::loadView('admin.reports.attendance_pdf', compact('meeting', 'asistencias'));
        return $pdf->download('Asistencia-'.$meeting->titulo.'.pdf');
    }

    /**
     * Vista del reporte en la web (Todos los usuarios)
     */
    public function reporteHoras()
    {
        // Traemos a TODOS los usuarios
        $usuarios = User::with(['attendances', 'ugel'])->get();
        $dataReporte = $this->mapUserHours($usuarios);

        return view('admin.reporte_horas', compact('dataReporte'));
    }

    /**
     * Descarga del PDF consolidado (Todos los usuarios)
     */
    public function descargarReporteHorasPDF()
    {
        $usuarios = User::with(['attendances', 'ugel'])->get();
        $dataReporte = $this->mapUserHours($usuarios);

        $pdf = Pdf::loadView('admin.reports.horas_pdf', compact('dataReporte'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Reporte-Consolidado-Horas-'.now()->format('d-m-Y').'.pdf');
    }

    /**
     * Función privada para no repetir la lógica de cálculo en Web y PDF
     */
    private function mapUserHours($usuarios)
    {
        return $usuarios->map(function ($user) {
            $totalMinutos = 0;
            $conteoAsistencias = 0;

            foreach ($user->attendances as $asistencia) {
                if ($asistencia->entrada && $asistencia->salida) {
                    $entrada = Carbon::parse($asistencia->entrada);
                    $salida = Carbon::parse($asistencia->salida);
                    $totalMinutos += $entrada->diffInMinutes($salida);
                    $conteoAsistencias++;
                }
            }

            $horas = floor($totalMinutos / 60);
            $minutos = $totalMinutos % 60;

            return [
                'nombre' => $user->name,
                'dni'    => $user->dni,
                'ugel'   => $user->ugel->nombre ?? 'N/A',
                'cargo'  => $user->cargo ?? 'Administrador',
                'total_reuniones'   => $conteoAsistencias,
                'horas_formateadas' => "{$horas}h {$minutos}m",
                'total_horas_decimal' => round($totalMinutos / 60, 2)
            ];
        });
    }
}