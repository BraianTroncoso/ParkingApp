<?php

namespace App\Filament\Resources\ParkingDistanceLogResource\Pages;

use App\Filament\Resources\ParkingDistanceLogResource;
use Filament\Resources\Pages\ViewRecord;

class ViewParkingDistanceLog extends ViewRecord
{
    protected static string $resource = ParkingDistanceLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Solo vista, no editable
        ];
    }
}