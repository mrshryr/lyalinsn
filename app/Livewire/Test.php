<?php

namespace App\Livewire;

use Livewire\Component;
use App\Repositories\SomeRepository;


class Test extends Component
{
    public $name;
 
    public $email;
 
    public function mount()
    {
        $this->name = \Auth::user()->name;
 
        $this->email = \Auth::user()->email;

        
    }
    public function render()
    {
        return view('livewire.test');
    }
}

    
