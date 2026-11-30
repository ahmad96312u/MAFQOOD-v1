<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        if (! in_array((int) $user->id, [(int) $conversation->sender_id, (int) $conversation->receiver_id], true)) {
            return false;
        }
        $item = $conversation->item;
        if (! $item || ! $user->can('view', $item)) {
            return false;
        }
        $claimantId = (int) $conversation->sender_id === (int) $item->user_id
            ? (int) $conversation->receiver_id : (int) $conversation->sender_id;

        return $item->allowsContactFor($claimantId);
    }

    public function create(User $user): bool
    {
        return true;
    }
}
