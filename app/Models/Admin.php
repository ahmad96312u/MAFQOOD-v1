<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Melbedran\RolePermession\Concerns\HasRoles;

class Admin extends Authenticatable
{
    use HasRoles, TwoFactorAuthenticatable;

    protected $fillable = ['name', 'email', 'password', 'status', 'super_admin'];

    protected $attributes = ['status' => 'active', 'super_admin' => false];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'super_admin' => 'boolean', 'email_verified_at' => 'datetime'];
    }

    public function hasAbility(string $ability): bool
    {
        if ($this->super_admin) {
            return true;
        }

        return in_array($ability, $this->allowedAbilities(), true);
    }

    public function allowedAbilities(): array
    {
        $catalog = array_keys(config('role-permession.abilities', []));
        if ($this->super_admin) {
            return $catalog;
        }

        return $this->roles()->with('abilities')->get()->flatMap->abilities
            ->groupBy('ability')
            ->filter(fn ($decisions, $ability) => in_array($ability, $catalog, true)
                && ! $decisions->contains('type', 'deny') && $decisions->contains('type', 'allow'))
            ->keys()->all();
    }

    public function canBeManagedBy(self $actor): bool
    {
        return $actor->super_admin || (! $this->super_admin
            && array_diff($this->allowedAbilities(), $actor->allowedAbilities()) === []);
    }

    public function canBeDeletedBy(self $actor): bool
    {
        return $this->id !== $actor->id && $this->canBeManagedBy($actor);
    }
}
