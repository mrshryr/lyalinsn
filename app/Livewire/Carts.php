<?php

namespace App\Livewire;

use Livewire\Component;
use Auth;

class Carts extends Component
{

    public $cartCount;

    protected $listeners = ['refreshCartCount' => 'refreshCartCount'];
    public function mount()
    {
        $this->refreshCartCount();
    }


    public function render()
    {
        return view('livewire.carts');
    }

    public function refreshCartCount()
    {
        if (Auth::check()) {
            $this->cartCount = Auth::user()->cart()->count();
        } else {
            $this->cartCount = 0;
        }
    }
}
