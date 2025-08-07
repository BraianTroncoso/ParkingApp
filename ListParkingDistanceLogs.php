<?php

namespace App\Filament\Resources\ParkingDistanceLogResource\Pages;

use App\Filament\Resources\ParkingDistanceLogResource;
use Filament\Resources\Pages\ListRecords;

class ListParkingDistanceLogs extends ListRecords
{
    protected static string $resource = ParkingDistanceLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No permitir crear registros manualmente
        ];
    }
}