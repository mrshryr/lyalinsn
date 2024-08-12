<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\product;

class CategoryProducts extends Component
{
    use WithPagination;

    public $categoryId;

    public function mount($categoryId)
    {
        $this->categoryId = $categoryId;
    }

    public function render()
    {
        $products = Product::where('category_id', $this->categoryId)->paginate(6);

        return view('livewire.category-products', [
            'products' => $products,
        ]);
    }
}
