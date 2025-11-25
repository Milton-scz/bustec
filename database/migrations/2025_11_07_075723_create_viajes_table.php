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
        Schema::create('viajes', function (Blueprint $table) {
            $table->id(); // id autoincremental

            $table->foreignId('chofer_id')->constrained('users')->cascadeOnDelete(); // relación con usuario chofer
            $table->foreignId('vehiculo_id')->constrained('vehiculos')->cascadeOnDelete(); // relación con vehículo
            $table->foreignId('ruta_id')->constrained('rutas')->cascadeOnDelete(); // relación con ruta

            $table->date('fecha_salida'); // fecha de salida
            $table->time('hora_salida');  // hora de salida
            $table->integer('estado')->default(0); // estado del viaje: 0 = disponible, 1 = en curso, 2 = finalizado, 3 = cancelado
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viajes');
    }
};
