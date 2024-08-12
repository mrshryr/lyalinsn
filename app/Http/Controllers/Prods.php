<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
class Prods extends Controller
{
    public function prods($categoryId = null)
    {
        if ($categoryId) {
            $products = Product::where('category_id', $categoryId)->paginate(6);
        } else {
            $products = Product::paginate(6);
        }
        
        return view('prods', ['products' => $products, 'categoryId' => $categoryId]);
    }
}
