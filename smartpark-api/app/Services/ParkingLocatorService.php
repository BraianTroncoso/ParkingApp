<?php

namespace App\Services;

use App\Models\Parking;
use Illuminate\Support\Facades\DB;

class ParkingLocatorService
{
    /**
     * Radio de la Tierra en metros
     */
    private const EARTH_RADIUS = 6371000;

    /**
     * Encuentra el parking más cercano a una ubicación dada
     * usando la fórmula de Haversine
     *
     * @param float $latitude
     * @param float $longitude
     * @return array|null
     */
    public function findNearestParking(float $latitude, float $longitude): ?array
    {
        // Consulta SQL con cálculo de Haversine
        $nearest = Parking::select('parkings.*')
            ->selectRaw("
                (
                    ? * acos(
                        cos(radians(?)) * 
                        cos(radians(latitud)) * 
                        cos(radians(longitud) - radians(?)) + 
                        sin(radians(?)) * 
                        sin(radians(latitud))
                    )
                ) AS distance
            ", [
                self::EARTH_RADIUS,
                $latitude,
                $longitude,
                $latitude
            ])
            ->orderBy('distance', 'asc')
            ->first();

        if (!$nearest) {
            return null;
        }

        return [
            'parking' => $nearest,
            'distance' => $nearest->distance
        ];
    }

    /**
     * Encuentra todos los parkings dentro de un radio específico
     *
     * @param float $latitude
     * @param float $longitude
     * @param float $radiusInMeters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findParkingsWithinRadius(float $latitude, float $longitude, float $radiusInMeters)
    {
        return Parking::select('parkings.*')
            ->selectRaw("
                (
                    ? * acos(
                        cos(radians(?)) * 
                        cos(radians(latitud)) * 
                        cos(radians(longitud) - radians(?)) + 
                        sin(radians(?)) * 
                        sin(radians(latitud))
                    )
                ) AS distance
            ", [
                self::EARTH_RADIUS,
                $latitude,
                $longitude,
                $latitude
            ])
            ->having('distance', '<=', $radiusInMeters)
            ->orderBy('distance', 'asc')
            ->get();
    }

    /**
     * Calcula la distancia entre dos puntos usando Haversine
     *
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @return float Distancia en metros
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos($latFrom) * cos($latTo) *
            sin($lonDelta / 2) * sin($lonDelta / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::EARTH_RADIUS * $c;
    }
}