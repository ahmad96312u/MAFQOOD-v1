<?php

return [
    // [$route, $pattern, $icon, $label, $description]
    [
        'route' => 'admin.dashboard',
        'pattern' => 'admin.dashboard',
        'icon' => 'fa-chart-pie',
        'label' => 'interface.overview',
        'description' => 'interface.monitor_platform_activity',
    ],
    [
        'route' => 'admin.site-reports.index',
        'pattern' => 'admin.site-reports.*',
        'icon' => 'fa-chart-column',
        'label' => 'interface.site_reports',
        'description' => 'interface.statistics_and_excel_export',
        'ability' => 'sitereports.view',
    ],
    [
        'route' => 'admin.users.index',
        'pattern' => 'admin.users.*',
        'icon' => 'fa-users',
        'label' => 'interface.users',
        'description' => 'interface.accounts_and_permissions',
        'ability' => 'users.view',
    ],
    [
        'route' => 'admin.items.index',
        'pattern' => 'admin.items.*',
        'icon' => 'fa-box-open',
        'label' => 'interface.items',
        'description' => 'interface.lost_and_found_items',
        'ability' => 'items.view',
    ],
    [
        'route' => 'admin.categories.index',
        'pattern' => 'admin.categories.*',
        'icon' => 'fa-layer-group',
        'label' => 'interface.categories',
        'description' => 'interface.organize_platform_content',
        'ability' => 'categories.view',
    ],
    [
        'route' => 'admin.reports.index',
        'pattern' => 'admin.reports.*',
        'icon' => 'fa-shield-halved',
        'label' => 'interface.reports',
        'description' => 'interface.review_and_community_safety',
        'ability' => 'reports.view',
    ],
    [
        'route' => 'role-permession.roles.index',
        'pattern' => 'role-permession.roles.*',
        'icon' => 'fa-shield',
        'label' => 'interface.roles_and_permissions',
        'description' => 'interface.manage_admin_permissions',
        'ability' => 'roles.view',
    ],
    [
        'route' => 'admin.admins.index',
        'pattern' => 'admin.admins.*',
        'icon' => 'fa-user-shield',
        'label' => 'interface.admins',
        'description' => 'interface.manage_platform_admins',
        'ability' => 'admins.view',
    ],
];
