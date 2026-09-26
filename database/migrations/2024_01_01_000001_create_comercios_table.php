<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Entidad: Comercio
    public function up(): void
    {
        Schema::create('comercios', function (Blueprint $table) {
            $table->id('idComercio');
            $table->string('nombre');
            $table->string('categoria', 60);
            $table->string('direccion');
            $table->string('telefono', 20);
            $table->string('horario', 60)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comercios');
    }
};
