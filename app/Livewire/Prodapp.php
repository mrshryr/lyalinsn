<?php

namespace App\Livewire;

use App\Models\product;
use Livewire\Component;

class Prodapp extends Component
{


    public $productId;
    public $similarProducts;

    public function mount($productId)
    {
        $this->productId = $productId;
        $this->findSimilarProducts();
    }

    public function findSimilarProducts()
    {
        $product = Product::find($this->productId);

        if ($product) {
            $name = $product->name;
            $firstFour = substr($name, 0, 3); // First 4 characters of the name
            $lastFour = substr($name, -3); // Last 4 characters of the name

            $this->similarProducts = Product::where(function ($query) use ($firstFour, $lastFour, $product) {
                $query->where('name', 'like', '%' . $firstFour . '%')
                      ->orWhere('name', 'like', '%' . $lastFour . '%');
            })
            ->where('id', '!=', $product->id)
            ->limit(5)
            ->get();
        }
    }
    public function render()
    {
        return view('livewire.prodapp');
    }
}
