<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parkings', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('direccion');
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->timestamps();
            
            // Índices para mejorar rendimiento en búsquedas geoespaciales
            $table->index(['latitud', 'longitud'], 'idx_parking_coordinates');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parkings');
    }
};