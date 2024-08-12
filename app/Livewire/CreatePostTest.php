<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Livewire\CreatePost;
use Livewire\Livewire;
use App\Models\Post;
class CreatePostTest extends Component
{

    public $search = '';
    public $page = 1;
 
    protected $queryString = [
        'search' => ['except' => '', 'as' => 's'],
        'page' => ['except' => 1, 'as' => 'p'],
    ];
    public function render()
    {
        return view('livewire.create-post-test', [
            'posts' => Post::where('title', 'like', '%'.$this->search.'%')->get(),
        ]);
    }
   // public function render()
   // {
    //    return view('livewire.create-post-test');
   // }
}
