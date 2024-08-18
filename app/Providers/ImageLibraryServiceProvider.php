<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use OuterWeb\ImageLibrary\Facades\ImageLibrary;
use OuterWeb\ImageLibrary\Entities\AspectRatio;
use OuterWeb\ImageLibrary\Entities\ConversionDefinition;
use OuterWeb\ImageLibrary\Entities\Effects;

class ImageLibraryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        ImageLibrary::addConversionDefinition(
            ConversionDefinition::make()
                ->name('thumbnail')
                ->label('Thumbnail')
                ->translateLabel()
                ->aspectRatio(
                    AspectRatio::make(1, 1)
                )
                ->defaultWidth(100)
                ->defaultHeight(100)
                ->effects(
                    Effects::make()
                        ->blur(10)
                        ->pixelate(10)
                        ->greyscale()
                        ->sepia()
                        ->sharpen(10)
                )
                ->createSync()
        );

    }
}
