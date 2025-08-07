<?php

use App\Http\Controllers\Api\ParkingController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {
    // Rutas públicas para parkings
    Route::apiResource('parkings', ParkingController::class);
    
    // Endpoint para encontrar el parking más cercano
    Route::get('nearest-parking', [ParkingController::class, 'nearestParking']);
});