<?php

namespace App\Filament\Pages;

use ShuvroRoy\FilamentSpatieLaravelHealth\Pages\HealthCheckResults as BaseHealthCheckResults;
use Illuminate\Contracts\Support\Htmlable; // Import the Htmlable interface

class HealthCheckResults extends BaseHealthCheckResults
{
    protected static ?string $navigationIcon = 'heroicon-o-cpu-chip';

    public function getHeading(): string | Htmlable // Use correct type declaration
    {
        return 'Health Check Results'; // Add the missing semicolon
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Core';
    }
}
