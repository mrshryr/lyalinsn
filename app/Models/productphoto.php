<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;


class productphoto extends Model implements HasMedia
{
    

    use HasFactory;use InteractsWithMedia;

    protected $fillable = ['imagepath', 'product_id'];


    protected $casts = [
        'imagepath' => 'array',
        'documents' => 'array',
    ];
    
    protected function getFieldsToDeleteMedia(): array
    {
        return ['imagepath', 'documents'];
    }
    public function product()
    {
        return $this->belongsTo(product::class, 'product_id');
    }
    public function getImagePathAttribute($value)
{
    // Convert to array if it's a string
    return is_string($value) ? [$value] : $value;
}



    public function hasDocuments($collectionName = 'documents'): bool
    {
        return $this->hasMedia($collectionName);
    }
}
