<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class prod extends Controller
{
    public function prod()
    {
        // Show the form to create a new photo
        return view('prod');
    }
}
