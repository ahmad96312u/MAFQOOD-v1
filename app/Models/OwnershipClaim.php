<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OwnershipClaim extends Model
{
    protected $fillable = ['user_id', 'question', 'answer', 'status', 'decision_note', 'reviewed_at'];

    protected $hidden = ['answer', 'question', 'decision_note'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
