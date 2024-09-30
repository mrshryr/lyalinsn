<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ChatMessage;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function storeChatMessage(Request $request, $friendId)
    {
        \Log::info('Storing message for friend ID: ' . $friendId, $request->all());
    
        try {
            // Existing message storage logic here
    
            return response()->json(['success' => 'Message stored successfully']);
        } catch (\Exception $e) {
            \Log::error('Failed to store chat message.', [
                'error' => $e->getMessage(),
                'stack' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Failed to store message'], 500);
        }
    }
    
}
