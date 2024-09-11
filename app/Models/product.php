<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;
use App\Models\category;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;


class product extends Model
{
    use HasFactory;
    use HasTranslations;
    use SoftDeletes;



    public function Category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public $translatable = ['image_description']; // Example attribute

    public function productphoto()
    {
        return $this->hasMany(productphoto::class);
    }
    

    protected $fillable = [
        'name',
        'description',
        'imagepath',
        'quantity',
        'price',
        'category_id'
        
    ];

    protected $attributes = [
        'quantity' => 0, // Default value for quantity
    ];

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class)->where('user_id', auth()->id());
    }

  
}
