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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id(); // id autoincremental

            $table->date('fechapago'); // fecha del pago
            $table->tinyInteger('estado')->default(0); // estado: 0=pending, 1=pagado
            $table->tinyInteger('metodopago'); // método de pago (1=efectivo, 2=tarjeta, etc.)
            $table->decimal('monto', 10, 2); // monto del pago

            // Relación con venta
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
