<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Entidad: Detalle_Pedido. Relacion N:M entre Pedido y Producto
    public function up(): void
    {
        Schema::create('detalle_pedidos', function (Blueprint $table) {
            $table->id('idDetalle');
            $table->foreignId('idPedido')->constrained('pedidos', 'idPedido')->cascadeOnDelete();
            $table->foreignId('idProducto')->constrained('productos', 'idProducto')->cascadeOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('subtotal', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_pedidos');
    }
};
