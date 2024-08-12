<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\product;

class Productphots extends Component
{

    public $product;
    public $relatedima;
    public $productid;

    public function mount($productid)
    {
        $this->productid = $productid;
        $this->product = Product::with('Category', 'productphoto')->find($productid);

        $this->relatedima = Product::where('category_id', $this->product->category_id)
            ->where('id', '!=', $productid)
            ->inRandomOrder()
            ->limit(3)
            ->get();
    }
    public function render()
    {
        return view('livewire.productphots');
    }
}
