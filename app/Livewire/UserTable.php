<?php

namespace App\Livewire;
use App\Models\product;

use Livewire\Component;
use App\Models\User;

class UserTable extends Component
{
    public $search ='';
   

    public function render()
    {
        $results =[];

       if(strlen($this->search)>=1){

         $results = Product::where('name', 'like', '%'.$this->search.'%')->limit(4)->get();

      }

     return view('livewire.user-table', [
      'Products' => $results,
      ]);
        //return view('livewire.user-table'); // Assuming your Livewire view file is in resources/views/livewire/user-table.blade.php
    }
}
