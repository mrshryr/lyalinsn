<?php

namespace App\Filament\Resources\ProductphotoResource\Pages;

use App\Filament\Resources\ProductphotoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;


class EditProductphoto extends EditRecord
{
    protected static string $resource = ProductphotoResource::class;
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
