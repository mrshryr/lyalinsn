<?php

namespace App\Filament\Resources\ProductphotoResource\Pages;

use App\Filament\Resources\ProductphotoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;


class CreateProductphoto extends CreateRecord
{
    protected static string $resource = ProductphotoResource::class;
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
