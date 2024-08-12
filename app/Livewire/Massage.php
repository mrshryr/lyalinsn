<?php

namespace App\Livewire;
use App\Models\Message;
use Livewire\Component;

class Massage extends Component
{
    public $content;

    public function sendMessage()
    {
        $validatedData = $this->validate([
            'content' => 'required|string|max:255',
        ]);

        $message = new Message();
        $message->user_id = auth()->id();
        $message->content = $validatedData['content'];
        $message->save();

        $this->content = ''; // Clear input field after sending message
    }
    public function delete($id) 
    {
        $content = Message::where('id', $id)->first();
     $content->delete();
    }
 

    public function render()
    {
        $messages = Message::with('user')->latest()->get();

        return view('livewire.massage', [
            'messages' => $messages,
        ]);
    }
}
