<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\MessageRequest;
use App\Models\Conversation;
use App\Actions\Conversations\SendMessage;

class MessageController extends Controller
{
    public function store(MessageRequest $request, Conversation $conversation, SendMessage $sendMessage)
    {
        $sendMessage->handle($conversation, $request->user(), $request->validated('body'));

        return redirect()->route('conversations.show', $conversation);
    }
}
