<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarrtController extends Controller
{
    public function Carrt()
    {
        // Show the form to create a new photo
        return view('carrt');
    }
}
