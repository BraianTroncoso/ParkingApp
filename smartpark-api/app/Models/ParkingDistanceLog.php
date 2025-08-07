<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingDistanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'latitud',
        'longitud',
        'distancia_mas_cercana',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'latitud' => 'decimal:7',
        'longitud' => 'decimal:7',
        'distancia_mas_cercana' => 'decimal:2',
    ];
}