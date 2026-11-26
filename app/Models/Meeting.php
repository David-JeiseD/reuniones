<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'titulo', 'descripcion', 'lugar', 'latitud', 'longitud', 'fecha', 'hora_inicio',
        'entrada_desde', 'entrada_hasta', 
        'salida_desde', 'salida_hasta',
        'entrada_2_desde', 'entrada_2_hasta',
        'salida_2_desde', 'salida_2_hasta',
        'permitir_multiples','habilitar_tarde'
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
