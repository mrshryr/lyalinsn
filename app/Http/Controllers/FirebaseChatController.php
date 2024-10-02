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
        ->withServiceAccount(base_path('/messages-f341a-firebase-adminsdk-yzmuq-4f4b03f016.json'))
        ->withDatabaseUri('https://messages-f341a-default-rtdb.asia-southeast1.firebasedatabase.app/');
            
        $this->database = $firebase->createDatabase();
        $this->middleware('auth');
        
    }

    /**
     * Retrieve chat messages between two users from Firebase.
     */
    public function getChatMessages(User $friend)
    {
        $currentUserId = Auth::id();
        $friendId = $friend->id;
    
        $chatId = $currentUserId < $friendId ? "{$currentUserId}_{$friendId}" : "{$friendId}_{$currentUserId}";
        $messagesPath = "chat-messages/{$chatId}";
    
        $messages = $this->database->getReference($messagesPath)->orderByKey()->getValue();
        return response()->json($messages ?? [], 200);
    }
    /**
     * Store a new chat message in Firebase.
     */

}
