<?php

namespace App\Models;

use App\Actions\Profile\SaveUserProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $attributes = ['is_active' => true];

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'region_id',
        'avatar', 'is_active', 'locale', 'father_name', 'birth_date', 'district',
    ];

    protected $hidden = ['password', 'remember_token', 'father_name', 'birth_date'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'birth_date' => 'date',
        ];
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function isAdmin(): bool
    {
        return false;
    }

    public function avatarUrl(): string
    {
        return $this->avatar
            ? asset('storage/'.$this->avatar)
            : asset('images/avatar-placeholder.svg');
    }

    public function updateProfilePhoto($photo): void
    {
        app(SaveUserProfile::class)->save($this, [], $photo);
    }
}
