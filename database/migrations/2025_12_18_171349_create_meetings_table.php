<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('lugar');
            $table->decimal('latitud', 10, 8)->nullable();
            $table->decimal('longitud', 11, 8)->nullable();
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('entrada_desde')->nullable();
            $table->time('entrada_hasta')->nullable();
            $table->time('salida_desde')->nullable();
            $table->time('salida_hasta')->nullable();

            $table->time('entrada_2_desde')->nullable();
            $table->time('entrada_2_hasta')->nullable();
            $table->time('salida_2_desde')->nullable();
            $table->time('salida_2_hasta')->nullable();
            $table->timestamps();
            // Múltiples asistencias
            $table->boolean('permitir_multiples')->default(false);
            $table->boolean('habilitar_tarde')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
