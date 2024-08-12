<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['imagepath']) && $data['imagepath'] instanceof \Illuminate\Http\UploadedFile) {
            $data['imagepath'] = $this->handleFileUpload($data['imagepath']);
        }

        return $data;
    }

    private function handleFileUpload($file)
    {
        return $file->storeAs('images', Str::uuid()->toString() . '.' . $file->getClientOriginalExtension(), 'public');
    }


    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
