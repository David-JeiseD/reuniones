<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function marcarEntrada(Request $request)
    {
        // 1. VALIDACIÓN DE DATOS RECIBIDOS (Del segundo código)
        $request->validate([
            'meeting_id' => 'required|exists:meetings,id',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ]);

        $reunion = Meeting::findOrFail($request->meeting_id);
        $ahora = now();
        $horaActual = $ahora->format('H:i:s');

        // 2. VALIDACIÓN DE DISTANCIA (Igual en ambos)
        $distancia = $this->calcularDistancia($request->latitud, $request->longitud, $reunion->latitud, $reunion->longitud);
        
        if ($distancia > 0.150) {
            return response()->json([
                'success' => false, 
                'message' => 'Estás muy lejos. Distancia: ' . round($distancia * 1000) . ' metros.'
            ], 403);
        }

        // 3. DETERMINAR EL BLOQUE (Con el candado 'habilitar_tarde' del primer código)
        $bloque = null;

        // Verificar Turno Mañana
        if ($reunion->entrada_desde && $reunion->entrada_hasta) {
            if ($horaActual >= $reunion->entrada_desde && $horaActual <= $reunion->entrada_hasta) {
                $bloque = 'Mañana';
            }
        }

        // Verificar Turno Tarde (CON CANDADO DE SEGURIDAD)
        if (!$bloque && $reunion->habilitar_tarde && $reunion->entrada_2_desde && $reunion->entrada_2_hasta) {
            if ($horaActual >= $reunion->entrada_2_desde && $horaActual <= $reunion->entrada_2_hasta) {
                $bloque = 'Tarde';
            }
        }

        if (!$bloque) {
            return response()->json(['success' => false, 'message' => 'Fuera de rango horario para entrada.'], 403);
        }

        // 4. VALIDAR SI YA MARCÓ EN ESTE BLOQUE
        if (!$reunion->permitir_multiples) {
            $existe = Attendance::where('user_id', Auth::id())
                                ->where('meeting_id', $reunion->id)
                                ->where('bloque', $bloque)
                                ->exists();
            if ($existe) {
                return response()->json(['success' => false, 'message' => "Ya registraste tu entrada de la $bloque."], 403);
            }
        }

        // 5. REGISTRAR
        Attendance::create([
            'user_id' => Auth::id(),
            'meeting_id' => $reunion->id,
            'entrada' => $ahora,
            'bloque' => $bloque,
            'estado' => $this->calcularEstado($reunion, $ahora, $bloque)
        ]);

        return response()->json(['success' => true, 'message' => "Entrada $bloque registrada."]);
    }

    public function marcarSalida(Request $request)
    {
        $request->validate([
            'meeting_id' => 'required|exists:meetings,id',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ]);

        $reunion = Meeting::findOrFail($request->meeting_id);
        $ahora = now();
        $horaActual = $ahora->format('H:i:s');

        // 1. DISTANCIA
        $distancia = $this->calcularDistancia($request->latitud, $request->longitud, $reunion->latitud, $reunion->longitud);
        if ($distancia > 0.150) {
            return response()->json(['success' => false, 'message' => 'Debes estar en el lugar para salir.'], 403);
        }

        // 2. DETERMINAR BLOQUE DE SALIDA (CON CANDADO)
        $bloque = null;
        if ($horaActual >= $reunion->salida_desde && $horaActual <= $reunion->salida_hasta) {
            $bloque = 'Mañana';
        } elseif ($reunion->habilitar_tarde && $horaActual >= $reunion->salida_2_desde && $horaActual <= $reunion->salida_2_hasta) {
            $bloque = 'Tarde';
        }

        if (!$bloque) {
            return response()->json(['success' => false, 'message' => 'No estás en horario de salida permitido.'], 403);
        }

        // 3. BUSCAR ENTRADA ABIERTA
        $asistencia = Attendance::where('user_id', Auth::id())
                                ->where('meeting_id', $reunion->id)
                                ->where('bloque', $bloque)
                                ->whereNull('salida')
                                ->latest()
                                ->first();

        if (!$asistencia) {
            return response()->json(['success' => false, 'message' => "No tienes una entrada abierta en el bloque $bloque."], 403);
        }

        $asistencia->update(['salida' => $ahora]);

        return response()->json(['success' => true, 'message' => "Salida $bloque registrada."]);
    }

    private function calcularDistancia($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1); $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }

    private function calcularEstado($reunion, $ahora, $bloque) {
        // La tarde se mide contra el inicio de su propia ventana, no contra la hora de la mañana
        $hora = $bloque === 'Tarde' ? $reunion->entrada_2_desde : $reunion->hora_inicio;
        $horaInicioOficial = Carbon::parse($reunion->fecha)->setTimeFromTimeString($hora);
        return ($ahora->gt($horaInicioOficial->addMinutes(15))) ? 'Tardanza' : 'Presente';
    }
}