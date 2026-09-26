<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Entidad: Pedido. Relaciones: Cliente Realiza (1:N), Comercio Recibe (1:N), Repartidor Entrega (0,1:N)
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id('idPedido');
            $table->foreignId('idCliente')->constrained('users', 'idCliente')->cascadeOnDelete();
            $table->foreignId('idComercio')->constrained('comercios', 'idComercio')->cascadeOnDelete();
            $table->foreignId('idRepartidor')->nullable()->constrained('repartidores', 'idRepartidor')->nullOnDelete();
            $table->timestamp('fecha')->useCurrent();
            $table->enum('estado', ['pendiente', 'confirmado', 'en_camino', 'entregado', 'cancelado'])->default('pendiente');
            $table->decimal('total', 8, 2)->default(0);
            $table->string('direccion_entrega');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
