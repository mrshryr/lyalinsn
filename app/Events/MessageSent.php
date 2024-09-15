<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\ChatMessage;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $sender;
    public $message;
    public $time;
    public function __construct($sender, $message, $time)
    {
        $this->sender = $sender;
        $this->message = $message;
        $this->time = $time;
    }

    public function broadcastOn()
    {
        // Broadcasting the message to a private channel between sender and receiver
        return new PrivateChannel('chat.' . $this->message->sender_id . '.' . $this->message->receiver_id);


    }

    public function broadcastWith()
    {
        return [
            'sender' => [
                'id' => $this->message->sender->id,
                'name' => $this->message->sender->name,
            ],
            'message' => $this->message->text,
            'time' => $this->message->created_at->format('H:i')
        ];
    }
}
