<?php

namespace App\Providers;

use Filament\Panel;
use Filament\PanelProvider;
use Outerweb\FilamentImageLibrary\Filament\Plugins\FilamentImageLibraryPlugin;

class FilamentPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
        ->id('admin')
        ->path('admin')
        
        // Add the FilamentImageLibraryPlugin with custom configuration
        ->plugins([
            FilamentImageLibraryPlugin::make()
                ->addAllowedDisk('public', 'Public images')
                ->navigationSort(10) // Set the navigation sort index for the image library page
                // Uncomment and adjust as needed
                // ->addAllowedDisk('another-disk', 'Another Disk')
                // ->enablePackageConversionDefinitions()
        ]);
    }
}