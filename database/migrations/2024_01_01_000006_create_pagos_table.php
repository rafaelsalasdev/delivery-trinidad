<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Entidad: Pago. Relacion Pedido Tiene Pago (1:1)
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id('idPago');
            $table->foreignId('idPedido')->unique()->constrained('pedidos', 'idPedido')->cascadeOnDelete();
            $table->enum('metodo', ['efectivo', 'qr', 'transferencia'])->default('efectivo');
            $table->decimal('monto', 8, 2);
            $table->timestamp('fecha')->useCurrent();
            $table->enum('estado', ['pendiente', 'pagado'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
