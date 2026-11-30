<?php

namespace App\Models;

use Illuminate\Support\Facades\Schema;
use Melbedran\RolePermession\Models\Role as PackageRole;

class Role extends PackageRole
{
    protected static function booted(): void
    {
        static::creating(function (self $role) {
            // Older installations retain these required columns from the original roles table.
            foreach (['display_name_ar', 'display_name_en'] as $column) {
                if (Schema::hasColumn($role->getTable(), $column) && $role->getAttribute($column) === null) {
                    $role->setAttribute($column, $role->name);
                }
            }
        });
    }
}
