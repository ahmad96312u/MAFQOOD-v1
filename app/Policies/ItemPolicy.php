<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function changeStatus(User $user, Item $item): bool
    {
        return $this->update($user, $item) && $item->status !== 'hidden';
    }

    public function update(User $user, Item $item): bool
    {
        return $user->id === $item->user_id;
    }

    public function delete(User $user, Item $item): bool
    {
        return $user->id === $item->user_id;
    }

    public function view(?User $user, Item $item): bool
    {
        if ($item->status === 'hidden') {
            return $user && ($user->id === $item->user_id);
        }

        return true;
    }
}
