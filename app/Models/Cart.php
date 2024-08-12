<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\product;

class Cart extends Model
{
    use HasFactory;
    // protected $table = 'my_flights';

  
    public function product()
    {
        return $this->belongsTo(Product::class, 'prodcut_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function producte()
    {
        return $this->belongsTo(Product::class);
    }

    
}
