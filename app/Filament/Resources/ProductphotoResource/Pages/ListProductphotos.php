<?php

namespace App\Filament\Resources\ProductphotoResource\Pages;

use App\Filament\Resources\ProductphotoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProductphotos extends ListRecords
{
    protected static string $resource = ProductphotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
