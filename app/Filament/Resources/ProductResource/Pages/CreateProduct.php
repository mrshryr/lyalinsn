<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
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
}
