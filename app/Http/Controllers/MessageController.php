<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use App\Events\MessageSent;
class MessageController extends Controller
{
    public function fetchMessages($friendId)
    {
        $messages = Message::where(function ($query) use ($friendId) {
            $query->where('sender_id', Auth::id())
                  ->where('receiver_id', $friendId);
        })->orWhere(function ($query) use ($friendId) {
            $query->where('sender_id', $friendId)
                  ->where('receiver_id', Auth::id());
        })->get();

        return response()->json($messages);
    }

    public function getMessages($friendId)
    {
        $messages = Message::where(function ($query) use ($friendId) {
            $query->where('sender_id', auth()->id())
                  ->where('receiver_id', $friendId);
        })->orWhere(function ($query) use ($friendId) {
            $query->where('sender_id', $friendId)
                  ->where('receiver_id', auth()->id());
        })->orderBy('created_at', 'asc')->get();

        return response()->json($messages);
    }

    public function sendMessage(Request $request, $friendId)
    {
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $friendId,
            'text' => $request->message,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json(['status' => 'Message sent']);
    }
}
