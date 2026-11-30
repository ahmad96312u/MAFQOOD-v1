<?php

namespace App\Services\Admin;

use App\Models\Admin;
use App\Models\Role;

class AdminRoleAccess
{
    public function authorizeAssignment(Admin $actor, Admin $target, array $roleIds): void
    {
        abort_unless($target->canBeManagedBy($actor), 403);
        if ($actor->super_admin) {
            return;
        }

        $abilities = Role::whereKey($roleIds)->with('abilities')->get()->flatMap->abilities;
        $this->authorizeAbilities($actor, $abilities->where('type', 'allow')->pluck('ability')->all());
    }

    public function authorizeAbilities(Admin $actor, array $abilities): void
    {
        foreach (array_unique($abilities) as $ability) {
            abort_unless($actor->hasAbility($ability), 403, __('interface.you_cannot_grant_a_permission_you_do_not'));
        }
    }

    public function authorizeRoleChange(Admin $actor, Role $role, array $abilities): void
    {
        $this->authorizeAbilities($actor, array_keys(array_filter($abilities, fn ($type) => $type === 'allow')));
        $removedDenials = $role->abilities()->where('type', 'deny')->pluck('ability')
            ->filter(fn ($ability) => ($abilities[$ability] ?? 'inherit') !== 'deny')->all();
        $this->authorizeAbilities($actor, $removedDenials);
    }
}
