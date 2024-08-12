<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class categorController extends Controller
{
    public function Categor()
    {
        // Show the form to create a new photo
        return view('categor');
    }
    public function Productsn($productid)
    {
        // Show the form to create a new photo
        return view('productsn', ['productid' => $productid]);
    }
}
