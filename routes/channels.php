<?php

use Illuminate\Support\Facades\Broadcast;

// Conversation channel: only participants and admin can listen
Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    $convo = \App\Models\Conversation::find($conversationId);
    if (!$convo) return false;
    return $user->isAdmin()
        || $user->id === $convo->participant_a_id
        || $user->id === $convo->participant_b_id;
});
