<?php

namespace App\Filament\Resources\ProductphotoResource\Pages;

use App\Filament\Resources\ProductphotoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProductphoto extends EditRecord
{
    protected static string $resource = ProductphotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
