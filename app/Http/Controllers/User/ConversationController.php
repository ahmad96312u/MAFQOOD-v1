<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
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

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'body' => ['required', 'string', 'min:2', 'max:2000'],
        ]);
        $item = Item::findOrFail($data['item_id']);
        $this->authorize('view', $item);
        abort_if((int) $item->user_id === (int) Auth::id(), 403, __('interface.you_cannot_message_yourself'));
        abort_unless($item->allowsContactFor(Auth::id()), 403, __('interface.ownership_approval_is_required_first'));
        $conversation = Conversation::firstOrCreate([
            'item_id' => $item->id, 'sender_id' => Auth::id(), 'receiver_id' => $item->user_id,
        ]);
        $message = $conversation->messages()->create(['sender_id' => Auth::id(), 'body' => $data['body']]);
        $conversation->update(['last_message_at' => now()]);
        $item->user->notify(new NewMessageNotification($message));

        return redirect()->route('conversations.show', $conversation);
    }

    public function show(Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $conversation->messages()
            ->where('sender_id', '!=', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()->with('sender')->reorder('id', 'desc')->paginate(50)->withQueryString();
        $messages->setCollection($messages->getCollection()->reverse()->values());
        $conversation->load(['item', 'sender', 'receiver']);
        $other = $conversation->otherUser(Auth::id());
        Auth::user()->unreadNotifications()
            ->where('type', NewMessageNotification::class)->get()
            ->filter(fn ($notification) => (int) ($notification->data['conversation_id'] ?? 0) === (int) $conversation->id)
            ->each->markAsRead();

        if (request()->expectsJson()) {
            return response()->json([
                'html' => view('user.conversations.messages', compact('messages', 'other'))->render(),
            ])->header('Cache-Control', 'no-store');
        }

        return view('user.conversations.show', compact('conversation', 'messages'));
    }
}
