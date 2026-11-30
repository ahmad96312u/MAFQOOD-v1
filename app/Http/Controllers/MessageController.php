<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request, Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $data = $request->validate(['body' => 'required|string|min:1|max:2000']);

        $message = $conversation->messages()->create([
            'sender_id' => Auth::id(),
            'body' => $data['body'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        $recipient = $conversation->otherUser(Auth::id());
        $recipient->notify(new NewMessageNotification($message));

        return back();
    }
}
