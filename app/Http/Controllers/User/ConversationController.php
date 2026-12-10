<?php

namespace App\Http\Controllers\User;

use App\Actions\Conversations\SendMessage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Conversation;
use App\Models\Item;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'unread' => ['nullable', 'in:1'],
        ]);
        $q = trim($filters['q'] ?? '');
        $userId = Auth::id();
        $conversations = Conversation::query()->contactAccessible()
            ->forUser($userId)
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q, $userId) {
                $query->whereHas('item', fn ($item) => $item->where('title', 'like', '%'.$q.'%'))
                    ->orWhereHas('sender', fn ($user) => $user->where('id', '!=', $userId)->where('name', 'like', '%'.$q.'%'))
                    ->orWhereHas('receiver', fn ($user) => $user->where('id', '!=', $userId)->where('name', 'like', '%'.$q.'%'));
            }))
            ->when($filters['unread'] ?? false, fn ($query) => $query->whereHas('messages', fn ($messages) => $messages->where('sender_id', '!=', $userId)->whereNull('read_at')))
            ->with(['item.images', 'sender', 'receiver', 'latestMessage'])
            ->withCount(['messages as unread_count' => fn ($messages) => $messages->where('sender_id', '!=', $userId)->whereNull('read_at')])
            ->orderByDesc('last_message_at')->orderByDesc('id')->paginate(20)->appends($filters);

        return view('user.conversations.index', compact('conversations', 'q'));
    }

    public function store(Request $request, SendMessage $sendMessage)
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'body' => ['required', 'string', 'min:2', 'max:2000'],
        ]);
        $conversation = DB::transaction(function () use ($request, $data, $sendMessage) {
            $item = Item::whereKey($data['item_id'])->lockForUpdate()->firstOrFail();
            $this->authorize('view', $item);
            abort_if((int) $item->user_id === (int) $request->user()->id, 403, __('interface.you_cannot_message_yourself'));
            abort_unless($item->allowsContactFor($request->user()->id), 403, __('interface.ownership_approval_is_required_first'));
            $conversation = Conversation::firstOrCreate([
                'item_id' => $item->id, 'sender_id' => $request->user()->id, 'receiver_id' => $item->user_id,
            ]);
            $sendMessage->handle($conversation, $request->user(), $data['body']);

            return $conversation;
        });

        return redirect()->route('conversations.show', $conversation);
    }

    public function show(Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $messages = $conversation->messages()->with('sender')->reorder('id', 'desc')->paginate(50)->withQueryString();
        $messages->setCollection($messages->getCollection()->reverse()->values());
        $conversation->load(['item', 'sender', 'receiver']);
        $other = $conversation->otherUser(Auth::id());
        $incoming = $messages->getCollection()->where('sender_id', '!=', Auth::id())->pluck('id');
        if ($incoming->isNotEmpty()) {
            $conversation->messages()->whereKey($incoming)->whereNull('read_at')->update(['read_at' => now()]);
            Auth::user()->unreadNotifications()
                ->where('type', NewMessageNotification::class)
                ->where('data->conversation_id', $conversation->id)
                ->whereIn('data->message_id', $incoming)
                ->update(['read_at' => now()]);
        }

        if (request()->expectsJson()) {
            return response()->json([
                'html' => view('user.conversations.messages', compact('messages', 'other'))->render(),
            ])->header('Cache-Control', 'no-store');
        }

        return view('user.conversations.show', compact('conversation', 'messages'));
    }
}
