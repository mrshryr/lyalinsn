<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Auth;
class FirebaseChatController extends Controller
{ 
    
    protected $database;

    public function __construct()
    {
        // Initialize Firebase connection with service account and database URI
        $firebase = (new Factory)
            ->withServiceAccount(base_path('/chat-messages-3a43e-firebase-adminsdk-900c9-a7d2680eff.json'))
            ->withDatabaseUri('https://chat-messages-3a43e-default-rtdb.firebaseio.com/');
            
        $this->database = $firebase->createDatabase();
        $this->middleware('auth');
        
    }

    /**
     * Retrieve chat messages between two users from Firebase.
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

    /**
     * Store a new chat message in Firebase.
     */
    public function storeChatMessage(Request $request, User $friend)
{
    // Validate the incoming message request
    $validatedData = $request->validate([
        'message' => 'required|string|max:255',
    ]);

    $currentUserId = Auth::id();
    $friendId = $friend->id;

    // Create new chat message data
    $chatData = [
        'sender_id' => $currentUserId,
        'receiver_id' => $friendId,
        'message' => $validatedData['message'],
        'timestamp' => now()->timestamp,
    ];

    try {
        // Define Firebase database references
        $userFriendPath = "chats/{$currentUserId}_{$friendId}";
        $friendUserPath = "chats/{$friendId}_{$currentUserId}";

        // Push the message to both paths in the Firebase database
        $this->database->getReference($userFriendPath)->push($chatData);
        $this->database->getReference($friendUserPath)->push($chatData);

        // Broadcast the message to other users if broadcasting is enabled
        broadcast(new MessageSent($chatData));

        return response()->json($chatData, 201);
    } catch (\Exception $e) {
        // Log the error for debugging purposes
        \Log::error('Error storing message in Firebase: ' . $e->getMessage(), [
            'exception' => $e,
            'data' => $chatData
        ]);

        return response()->json([
            'error' => 'Unable to send message.',
            'message' => $e->getMessage()
        ], 500);
    }
}
}
