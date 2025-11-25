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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();

            // Relaciones con compradores y vendedores (pueden ser usuarios)
            $table->foreignId('comprador_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vendedor_id')->constrained('users')->cascadeOnDelete();



            $table->tinyInteger('tipo')->default(1); // tipo de venta
            $table->decimal('montototal', 10, 2);    // monto total de la venta
            $table->tinyInteger('estado')->default(0); // 0 = pendiente, 1 = pagado

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
