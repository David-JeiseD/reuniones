<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;


class MeetingController extends Controller
{
    public function index() {
        return redirect()->route('admin.dashboard');
    }

    public function create() {
        return view('admin.meetings.create'); // La vista del mapa que hicimos
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'lugar' => 'required',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'fecha' => 'required|date',
            'hora_inicio' => 'required|date_format:H:i',
            // Rangos opcionales; cada "hasta" debe ser posterior a su "desde"
            'entrada_desde' => 'nullable|date_format:H:i|required_with:entrada_hasta', 'entrada_hasta' => 'nullable|date_format:H:i|required_with:entrada_desde|after:entrada_desde',
            'salida_desde' => 'nullable|date_format:H:i|required_with:salida_hasta', 'salida_hasta' => 'nullable|date_format:H:i|required_with:salida_desde|after:salida_desde',
            // Si se habilita la tarde, su ventana de entrada es obligatoria
            'entrada_2_desde' => 'nullable|date_format:H:i|required_if:habilitar_tarde,1', 'entrada_2_hasta' => 'nullable|date_format:H:i|required_if:habilitar_tarde,1|after:entrada_2_desde',
            'salida_2_desde' => 'nullable|date_format:H:i|required_with:salida_2_hasta', 'salida_2_hasta' => 'nullable|date_format:H:i|required_with:salida_2_desde|after:salida_2_desde',
        ]);
    
        // Checkboxes: si no vienen marcados, no llegan en el request
        $data['permitir_multiples'] = $request->boolean('permitir_multiples');
        $data['habilitar_tarde'] = $request->boolean('habilitar_tarde');
    
        Meeting::create($data);
    
        return redirect()->route('admin.dashboard')->with('success', 'Reunión creada exitosamente.');
    }
}
