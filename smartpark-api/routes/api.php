<?php

use App\Http\Controllers\Api\ParkingController;
use Illuminate\Support\Facades\Route;

// Rutas públicas para parkings
Route::apiResource('parkings', ParkingController::class);

// Endpoint para encontrar el parking más cercano
Route::get('nearest-parking', [ParkingController::class, 'nearestParking']);