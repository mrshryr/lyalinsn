<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Reviews;
class FeedbackForm extends Component
{
    public $name;
    public $phone;

    public $email;
    public $subject;
    public $message;

    protected $rules = [
       'name' => ['required', 'max:100'],
        'phone' => 'required',
        'email' => 'required',
        'subject' => 'required',
        'message' => 'required'
    ];

    
    public function submitForm()
    {
        $this->validate();

        $review = Reviews::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
        ]);

        session()->flash('message', 'Thank you for your feedback!');

        

        // Clear form fields
        $this->reset();
    }

    public function render()
    {
       
        return view('livewire.feedback-form');
    }

}
