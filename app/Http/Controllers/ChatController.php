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
    $request->validate([
        'message' => 'nullable|string',
        'file' => 'nullable|file|mimes:jpg,jpeg,png,gif'
    ]);

    $fileUrl = null;

    // Handle file upload
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $fileUrl = $file->store('uploads', 'public'); // Ensure this path is correct
    }

    // Store message with file URL
    $message = ChatMessage::create([
        'sender_id' => auth()->id(),
        'receiver_id' => $friendId,
        'text' => $request->message,
        'file_url' => $fileUrl ? '/storage/' . $fileUrl : null,
    ]);

    return response()->json($message);
}

}
