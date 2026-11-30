<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = ['item_id', 'sender_id', 'receiver_id', 'last_message_at'];

    protected $casts = ['last_message_at' => 'datetime'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function otherUser(int $userId): User
    {
        return $this->sender_id === $userId ? $this->receiver : $this->sender;
    }

    public function scopeForUser($q, int $userId)
    {
        return $q->where(fn ($participants) => $participants->where('sender_id', $userId)->orWhere('receiver_id', $userId));
    }

    public function scopeContactAccessible($query)
    {
        return $query->whereHas('item', fn ($items) => $items
            ->where(fn ($visibility) => $visibility->where('status', '!=', 'hidden')->orWhere('user_id', auth('web')->id()))
            ->where(fn ($contact) => $contact->where('type', 'lost')
                ->orWhere(fn ($found) => $found->where('type', 'found')->whereHas('ownershipClaims', fn ($claims) => $claims
                    ->where('status', 'approved')->whereColumn('ownership_claims.question', 'items.verification_question')
                    ->whereRaw('ownership_claims.user_id = CASE WHEN conversations.sender_id = items.user_id THEN conversations.receiver_id ELSE conversations.sender_id END')))));
    }
}
