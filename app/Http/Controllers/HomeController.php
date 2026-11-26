<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $hoy = today()->toDateString();
        $userId = Auth::id();
    
        // 1. Obtenemos TODAS las reuniones programadas para hoy
        $reunionesHoy = Meeting::whereDate('fecha', $hoy)->get();
    
        // 2. Cargamos TODAS las asistencias del usuario de hoy
        // Quitamos el keyBy() para que traiga tanto la de la mañana como la de la tarde
        $asistenciasHoy = Attendance::where('user_id', $userId)
            ->whereIn('meeting_id', $reunionesHoy->pluck('id'))
            ->get(); // Retorna una colección limpia
    
        // 3. Próximas reuniones (de mañana en adelante)
        $proximasReuniones = Meeting::whereDate('fecha', '>', $hoy)
            ->orderBy('fecha', 'asc')
            ->get();
    
        // 4. Mi historial personal (últimas 10 asistencias)
        $miHistorial = Attendance::where('user_id', $userId)
            ->with('meeting')
            ->orderBy('entrada', 'desc')
            ->take(10)
            ->get();
    
        return view('home', compact('reunionesHoy', 'asistenciasHoy', 'proximasReuniones', 'miHistorial'));
    }
}