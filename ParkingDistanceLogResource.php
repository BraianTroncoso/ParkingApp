<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParkingDistanceLogResource\Pages;
use App\Models\ParkingDistanceLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ParkingDistanceLogResource extends Resource
{
    protected static ?string $model = ParkingDistanceLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    
    protected static ?string $navigationLabel = 'Logs de Distancia';
    
    protected static ?string $modelLabel = 'Log de Distancia';
    
    protected static ?string $pluralModelLabel = 'Logs de Distancia';
    
    protected static ?string $navigationGroup = 'Monitoreo';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información de la Búsqueda')
                    ->schema([
                        Forms\Components\TextInput::make('latitud')
                            ->required()
                            ->numeric()
                            ->disabled(),
                            
                        Forms\Components\TextInput::make('longitud')
                            ->required()
                            ->numeric()
                            ->disabled(),
                            
                        Forms\Components\TextInput::make('distancia_mas_cercana')
                            ->label('Distancia Más Cercana (metros)')
                            ->required()
                            ->numeric()
                            ->disabled(),
                    ])
                    ->columns(3),
                    
                Forms\Components\Section::make('Información Técnica')
                    ->schema([
                        Forms\Components\TextInput::make('ip_address')
                            ->label('Dirección IP')
                            ->disabled(),
                            
                        Forms\Components\Textarea::make('user_agent')
                            ->label('User Agent')
                            ->disabled()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('latitud')
                    ->numeric(7)
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('longitud')
                    ->numeric(7)
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('distancia_mas_cercana')
                    ->label('Distancia (m)')
                    ->numeric(2)
                    ->sortable()
                    ->badge()
                    ->color('danger'),
                    
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('distancia_alta')
                    ->label('Solo distancias > 1000m')
                    ->query(fn (Builder $query): Builder => $query->where('distancia_mas_cercana', '>', 1000)),
                    
                Tables\Filters\Filter::make('ultima_semana')
                    ->label('Última semana')
                    ->query(fn (Builder $query): Builder => $query->where('created_at', '>=', now()->subWeek())),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParkingDistanceLogs::route('/'),
            'view' => Pages\ViewParkingDistanceLog::route('/{record}'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    
    public static function canCreate(): bool
    {
        return false; // Solo lectura, se crean automáticamente
    }
}