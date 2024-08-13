<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class productphoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'imagepath',
        'product_id',
    ];

    public function product()
    {
        return $this->belongsTo(product::class, 'product_id');
    }
    
}
