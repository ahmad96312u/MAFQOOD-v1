<?php

namespace App\Actions\Conversations;

use App\Models\Conversation;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use App\Notifications\NewMessageNotification;
use Illuminate\Support\Facades\DB;

class SendMessage
{
    public function handle(Conversation $conversation, User $sender, string $body): void
    {
        DB::transaction(function () use ($conversation, $sender, $body) {
            $item = Item::whereKey($conversation->item_id)->lockForUpdate()->firstOrFail();
            $thread = Conversation::whereKey($conversation)->lockForUpdate()->firstOrFail();
            $thread->setRelation('item', $item);
            Gate::forUser($sender)->authorize('view', $thread);
            $message = $thread->messages()->create(['sender_id' => $sender->id, 'body' => $body]);
            $thread->update(['last_message_at' => $message->created_at]);
            $thread->otherUser($sender->id)->notify(new NewMessageNotification($message));
        });
    }
}
