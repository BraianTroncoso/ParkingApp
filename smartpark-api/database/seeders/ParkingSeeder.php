<?php

namespace Database\Seeders;

use App\Models\Parking;
use Illuminate\Database\Seeder;

class ParkingSeeder extends Seeder
{
    public function run(): void
    {
        // Crear algunos parkings específicos conocidos en Buenos Aires
        $parkingsConocidos = [
            [
                'nombre' => 'Estacionamiento Plaza San Martín',
                'direccion' => 'Av. Santa Fe 700, Buenos Aires',
                'latitud' => -34.5955,
                'longitud' => -58.3775,
            ],
            [
                'nombre' => 'Parking Obelisco',
                'direccion' => 'Av. 9 de Julio 1065, Buenos Aires',
                'latitud' => -34.6037,
                'longitud' => -58.3816,
            ],
            [
                'nombre' => 'Estacionamiento Puerto Madero',
                'direccion' => 'Pierina Dealessi 750, Buenos Aires',
                'latitud' => -34.6118,
                'longitud' => -58.3960,
            ],
            [
                'nombre' => 'Parking Recoleta',
                'direccion' => 'Av. Callao 1822, Buenos Aires',
                'latitud' => -34.5889,
                'longitud' => -58.3921,
            ],
            [
                'nombre' => 'Estacionamiento Palermo',
                'direccion' => 'Av. Santa Fe 3251, Buenos Aires',
                'latitud' => -34.5875,
                'longitud' => -58.4050,
            ],
        ];

        foreach ($parkingsConocidos as $parking) {
            Parking::create($parking);
        }

        // Crear parkings aleatorios adicionales usando el factory
        Parking::factory()->count(15)->create();
        Parking::factory()->count(5)->centrico()->create();
        Parking::factory()->count(3)->zonaNorte()->create();
    }
}