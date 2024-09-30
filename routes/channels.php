<?php

use Illuminate\Support\Facades\Broadcast;

// Define the private channel for user-specific chats
Broadcast::channel('chat.{id}', function ($user, $id) {
    // Ensure that the authenticated user is either the sender or the receiver
    return (int) $user->id === (int) $id;
});

// Define the presence channel for group chats or online status
Broadcast::channel('presence.chat', function ($user) {
    return [
        'id' => $user->id,
        'name' => $user->name
    ];
});



