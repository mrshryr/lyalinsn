<?php

namespace App\Livewire;
use Illuminate\Support\Facades\Auth;

use Livewire\Component;
use PharIo\Manifest\Email;
use App\Models\Post;

class CreatePost extends Component
{   
    public $title = '';
 
    public $content = '';
 
   

    public function save()
    {
        
        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'user_id' => auth()->id()
        ]);
 
    }

    
   
 
    public function delete($id) 
    {
        $posts = Post::where('id', $id)->first();
     $posts->delete();
    }
 
 
    public function render()
{
    return view('livewire.create-post', [

        'posts' => Auth::user()->posts,

    ]);
}
}
