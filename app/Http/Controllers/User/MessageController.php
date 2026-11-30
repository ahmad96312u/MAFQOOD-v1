<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\MessageRequest;
use App\Models\Conversation;
use App\Notifications\NewMessageNotification;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(MessageRequest $request, Conversation $conversation)
    {
        $data = $request->validated();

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
