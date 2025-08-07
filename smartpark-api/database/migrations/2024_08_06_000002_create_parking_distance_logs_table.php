<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_distance_logs', function (Blueprint $table) {
            $table->id();
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);
            $table->decimal('distancia_mas_cercana', 8, 2); // Distancia en metros
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            
            // Índice para consultas por fecha
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_distance_logs');
    }
};