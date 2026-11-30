<?php

use App\Models\Role;
use Melbedran\RolePermession\Models\RoleAbility;

return [

    /*
    |--------------------------------------------------------------------------
    | Abilities catalog (code => label)
    |--------------------------------------------------------------------------
    */
    'abilities' => [
        'roles.view' => 'interface.ability_roles_view',
        'roles.create' => 'interface.ability_roles_create',
        'roles.update' => 'interface.ability_roles_update',
        'roles.delete' => 'interface.ability_roles_delete',

        // categories
        'categories.view' => 'interface.ability_categories_view',
        'categories.create' => 'interface.ability_categories_create',
        'categories.update' => 'interface.ability_categories_update',
        'categories.delete' => 'interface.ability_categories_delete',
        // admins
        'admins.view' => 'interface.ability_admins_view',
        'admins.create' => 'interface.ability_admins_create',
        'admins.update' => 'interface.ability_admins_update',
        'admins.delete' => 'interface.ability_admins_delete',
        // items
        'items.view' => 'interface.ability_items_view',
        'items.update' => 'interface.ability_items_update',
        'items.delete' => 'interface.ability_items_delete',
        // users
        'users.view' => 'interface.ability_users_view',
        'users.update' => 'interface.ability_users_update',
        'users.delete' => 'interface.ability_users_delete',
        // reports
        'reports.view' => 'interface.ability_reports_view',
        'reports.update' => 'interface.ability_reports_update',
        // sitereports
        'sitereports.view' => 'interface.ability_sitereports_view',
        'sitereports.export' => 'interface.ability_sitereports_export',
    ],

    /*
    |--------------------------------------------------------------------------
    | Super-admin column on the user model (null = disabled)
    |--------------------------------------------------------------------------
    */
    'super_admin_column' => 'super_admin',

    'models' => [
        'role' => Role::class,
        'role_ability' => RoleAbility::class,
    ],

    'tables' => [
        'roles' => 'roles',
        'role_abilities' => 'role_abilities',
        'role_user' => 'role_user',
    ],

    'morph' => 'authorizable',

    'register_gates' => true,

    /*
    |--------------------------------------------------------------------------
    | Load package migrations automatically
    |--------------------------------------------------------------------------
    */
    'load_migrations' => true,

    'blade' => [
        'enabled' => true,
        'can' => 'canAbility',
        'cannot' => 'cannotAbility',
        'canAny' => 'canAnyAbility',
        'canAll' => 'canAllAbility',
    ],

    /*
    |--------------------------------------------------------------------------
    | Built-in admin UI (Blade)
    |--------------------------------------------------------------------------
    */
    'ui' => [
        'enabled' => true,
        'prefix' => 'admin/roles',
        'middleware' => ['web', 'auth:admin', 'admin.active'],
        'route_name_prefix' => 'role-permession.',
    ],

];
