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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id(); // id autoincremental
            $table->string('placa')->unique(); // placa del vehículo
            $table->integer('capacidad'); // capacidad de pasajeros
            $table->tinyInteger('estado')->default(1); // estado: 1=activo, 0=inactivo
            $table->string('foto')->nullable(); // URL de la foto del vehículo
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
