<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pos;
use App\Livewire\PostForm;

class Poss extends Component
{
    public PostForm $form; 
 
    public function save()
    {
        $this->validate();
 
        Pos::create(
            $this->form->all() 
        );
 
        return $this->redirect('/posts');
    }
    public function render()
    {
        return view('livewire.poss');
    }
}
