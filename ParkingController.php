<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingDistanceLog;
use App\Services\ParkingLocatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ParkingController extends Controller
{
    protected ParkingLocatorService $parkingLocator;

    public function __construct(ParkingLocatorService $parkingLocator)
    {
        $this->parkingLocator = $parkingLocator;
    }

    public function index(): JsonResponse
    {
        $parkings = Parking::all();
        
        return response()->json([
            'success' => true,
            'data' => $parkings,
            'message' => 'Parkings retrieved successfully'
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:500',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ]);

        $parking = Parking::create($validated);

        return response()->json([
            'success' => true,
            'data' => $parking,
            'message' => 'Parking created successfully'
        ], 201);
    }

    public function show(Parking $parking): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $parking,
            'message' => 'Parking retrieved successfully'
        ]);
    }

    public function update(Request $request, Parking $parking): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'direccion' => 'sometimes|required|string|max:500',
            'latitud' => 'sometimes|required|numeric|between:-90,90',
            'longitud' => 'sometimes|required|numeric|between:-180,180',
        ]);

        $parking->update($validated);

        return response()->json([
            'success' => true,
            'data' => $parking,
            'message' => 'Parking updated successfully'
        ]);
    }

    public function destroy(Parking $parking): JsonResponse
    {
        $parking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Parking deleted successfully'
        ]);
    }

    public function nearestParking(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
        ]);

        $result = $this->parkingLocator->findNearestParking(
            $validated['lat'], 
            $validated['lng']
        );

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'No parkings found'
            ], 404);
        }

        // Registrar si la distancia es mayor a 500m
        if ($result['distance'] > 500) {
            ParkingDistanceLog::create([
                'latitud' => $validated['lat'],
                'longitud' => $validated['lng'],
                'distancia_mas_cercana' => $result['distance'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            Log::info('Parking search exceeded 500m', [
                'lat' => $validated['lat'],
                'lng' => $validated['lng'],
                'distance' => $result['distance']
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'parking' => $result['parking'],
                'distance_meters' => round($result['distance'], 2),
                'distance_km' => round($result['distance'] / 1000, 2),
            ],
            'message' => 'Nearest parking found'
        ]);
    }
}