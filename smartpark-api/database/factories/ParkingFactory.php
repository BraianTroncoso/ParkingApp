<?php

namespace Database\Factories;

use App\Models\Parking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Parking>
 */
class ParkingFactory extends Factory
{
    protected $model = Parking::class;

    public function definition(): array
    {
        return [
            'nombre' => $this->faker->company() . ' Parking',
            'direccion' => $this->faker->streetAddress() . ', ' . $this->faker->city(),
            // Coordenadas aproximadas de Buenos Aires para hacer los datos más realistas
            'latitud' => $this->faker->latitude(-34.7, -34.5), // Rango de Buenos Aires
            'longitud' => $this->faker->longitude(-58.6, -58.3), // Rango de Buenos Aires
        ];
    }

    /**
     * Factory state para parking en el centro de Buenos Aires
     */
    public function centrico(): static
    {
        return $this->state(fn (array $attributes) => [
            'latitud' => $this->faker->latitude(-34.62, -34.58),
            'longitud' => $this->faker->longitude(-58.42, -58.36),
        ]);
    }

    /**
     * Factory state para parking en zona norte
     */
    public function zonaNorte(): static
    {
        return $this->state(fn (array $attributes) => [
            'latitud' => $this->faker->latitude(-34.55, -34.45),
            'longitud' => $this->faker->longitude(-58.55, -58.45),
        ]);
    }
}