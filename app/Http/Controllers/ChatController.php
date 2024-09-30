<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ChatMessage;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{

    public function store(Request $request, $friendId)
    {
        // Validate incoming message data
        $request->validate([
            'message' => 'required|string',
            'sender_id' => 'required|exists:users,id',
        ]);

        try {
            // Store the new message in the database
            $message = ChatMessage::create([
                'message' => $request->message,
                'sender_id' => $request->sender_id,
                'receiver_id' => $friendId, // Use the friend ID from the route
            ]);

            // Broadcast the message to other users
            broadcast(new MessageSent($message))->toOthers();

            return response()->json($message, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to send message.'], 500);
        }
    }

    public function index($friendId)
    {
        // Fetch all messages between the current user and the friend
        $messages = ChatMessage::where(function ($query) use ($friendId) {
            $query->where('sender_id', auth()->id())->where('receiver_id', $friendId);
        })->orWhere(function ($query) use ($friendId) {
            $query->where('sender_id', $friendId)->where('receiver_id', auth()->id());
        })->orderBy('created_at')->get();

        return response()->json($messages);
    }
}
