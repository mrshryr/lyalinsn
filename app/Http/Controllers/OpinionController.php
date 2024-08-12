<?php

namespace App\Http\Controllers;
use App\Models\Category;

use Illuminate\Http\Request;

class OpinionController extends Controller
{
    public function show($category_id)
    {
        $category = Category::findOrFail($category_id);

        // Perform your logic here, such as rendering a view or returning a response.
        return view('opinion.show', compact('category'));
    }
}
