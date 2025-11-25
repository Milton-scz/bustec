<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasajes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('viaje_id')->constrained()->onDelete('cascade');
            $table->foreignId('asiento_id')->constrained()->onDelete('cascade');
            $table->decimal('precio', 10, 2);
            $table->tinyInteger('estado')->default(0); // 0 = disponible, 1 = vendido, 2 = cancelado
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasajes');
    }
};
