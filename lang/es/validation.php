<?php

// Solo las reglas que usa la app; el resto cae al inglés (fallback_locale).
// "El campo :attribute" evita problemas de género con los nombres de campo.
return [
    'after' => 'El campo :attribute debe ser posterior al campo :date.',
    'between' => ['numeric' => 'El campo :attribute debe estar entre :min y :max.'],
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'date' => 'El campo :attribute no es una fecha válida.',
    'date_format' => 'El campo :attribute debe tener el formato :format.',
    'digits' => 'El campo :attribute debe tener :digits dígitos.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'exists' => 'El valor elegido en :attribute no es válido.',
    'image' => 'El campo :attribute debe ser una imagen.',
    'in' => 'El valor elegido en :attribute no es válido.',
    'max' => ['file' => 'El campo :attribute no debe pesar más de :max KB.', 'string' => 'El campo :attribute no debe superar :max caracteres.'],
    'mimes' => 'El campo :attribute debe ser un archivo de tipo: :values.',
    'min' => ['string' => 'El campo :attribute debe tener al menos :min caracteres.'],
    'numeric' => 'El campo :attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'required_if' => 'El campo :attribute es obligatorio.',
    'required_with' => 'El campo :attribute es obligatorio cuando se indica :values.',
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'Este :attribute ya está registrado.',

    'attributes' => [
        'name' => 'nombre', 'email' => 'correo', 'password' => 'contraseña', 'dni' => 'DNI',
        'cargo' => 'cargo', 'ugel_id' => 'UGEL', 'avatar' => 'foto', 'nombre' => 'nombre',
        'titulo' => 'título', 'lugar' => 'lugar', 'fecha' => 'fecha', 'hora_inicio' => 'hora de inicio',
        'latitud' => 'ubicación', 'longitud' => 'ubicación', 'meeting_id' => 'reunión',
        'entrada_desde' => 'entrada desde', 'entrada_hasta' => 'entrada hasta',
        'salida_desde' => 'salida desde', 'salida_hasta' => 'salida hasta',
        'entrada_2_desde' => 'entrada tarde desde', 'entrada_2_hasta' => 'entrada tarde hasta',
        'salida_2_desde' => 'salida tarde desde', 'salida_2_hasta' => 'salida tarde hasta',
    ],
];
