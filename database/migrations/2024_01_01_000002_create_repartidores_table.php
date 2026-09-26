<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Entidad: Repartidor
    public function up(): void
    {
        Schema::create('repartidores', function (Blueprint $table) {
            $table->id('idRepartidor');
            $table->string('nombre');
            $table->string('telefono', 20);
            $table->string('vehiculo', 40)->nullable();
            $table->boolean('disponible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repartidores');
    }
};
