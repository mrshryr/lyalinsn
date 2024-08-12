<?php

namespace App\Livewire;
use App\Models\Reviews;

use Livewire\Component;

class Review extends Component
{
    public $opinions;

    protected $listeners = [ 
        'reviewAdded' => 'render',
        'echo:reviews,ReviewAdded' => 'handleBroadcastedReview'
    ];

    public function mount()
    {
        $this->opinions = Reviews::latest()->get();
    }

    public function refreshReviews()
    {
        $this->opinions = Reviews::latest()->get();
    }

    public function handleBroadcastedReview($payload)
    {
        $this->opinions->prepend($payload['review']);
    }

    public function render()
    {
        $opinions = Reviews::latest()->get();
        return view('livewire.review',[
            'opinions' => $opinions,
        ]);
    }
}
