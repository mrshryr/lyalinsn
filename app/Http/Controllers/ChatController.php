<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ChatMessage;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Storage;
use App\Helpers\FirebaseHelper;

use Illuminate\Support\Facades\Auth;
class ChatController extends Controller
{

    protected $firebaseHelper;

    public function __construct(FirebaseHelper $firebaseHelper)
    {
        $this->firebaseHelper = $firebaseHelper;
    }

    /**
     * Retrieve old messages from the specified chat.
     *
     * @param Request $request
     * @param int $friendId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getChatMessages(Request $request, User $friend)
    {
        $currentUserId = Auth::id();
        $friendId = $friend->id;

        // Define the Firebase database reference path
        $messagesPath = "chats/{$currentUserId}_{$friendId}";
        
        // Retrieve messages from Firebase
        $messages = $this->database->getReference($messagesPath)->orderByKey()->getValue();

        // If no messages exist under the current path, try the reverse path
        if (empty($messages)) {
            $messagesPath = "chats/{$friendId}_{$currentUserId}";
            $messages = $this->database->getReference($messagesPath)->orderByKey()->getValue();
        }

        // Return the retrieved messages in a structured JSON response
        return response()->json($messages ?? [], 200);
    }
}
