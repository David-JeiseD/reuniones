<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;


class MeetingController extends Controller
{
    public function index() {
        $meetings = Meeting::orderBy('fecha', 'desc')->get();
        return view('admin.dashboard', compact('meetings')); // O una vista específica
    }

    public function create() {
        return view('admin.meetings.create'); // La vista del mapa que hicimos
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'lugar' => 'required',
            'latitud' => 'required',
            'longitud' => 'required',
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            // Validamos que los rangos sean opcionales
            'entrada_desde' => 'nullable', 'entrada_hasta' => 'nullable',
            'salida_desde' => 'nullable', 'salida_hasta' => 'nullable',
            'entrada_2_desde' => 'nullable', 'entrada_2_hasta' => 'nullable',
            'salida_2_desde' => 'nullable', 'salida_2_hasta' => 'nullable',
        ]);
    
        // Manejo del checkbox
        $data['permitir_multiples'] = $request->has('permitir_multiples') ? true : false;
    
        Meeting::create($data);
    
        return redirect()->route('admin.dashboard')->with('success', 'Reunión creada exitosamente.');
    }
}
