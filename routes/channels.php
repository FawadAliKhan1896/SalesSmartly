<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return $user->id === $id;
});

Broadcast::channel('conversation.{id}', function ($user, $id) {
    // Check if user belongs to the conversation or is admin
    $conversation = \App\Models\Conversation::find($id);
    if (!$conversation) return false;
    
    return $user->id === $conversation->contact->user_id || $user->isAdmin();
});
