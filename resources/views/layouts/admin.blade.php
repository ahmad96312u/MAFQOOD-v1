<!DOCTYPE html>
<html lang="{{ Multira::getCurrentLocale() }}" dir="{{ Multira::getCurrentLocaleDirection() }}" data-navigation-scope="admin">
{{-- <html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"> --}}
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('interface.dashboard')) - {{ __('messages.app_name') }} {{ __('interface.admin_suffix') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @include('admin.partials.styles')
    @stack('styles')
</head>
<body class="admin-body">
<a href="#admin-content" class="admin-skip"> {{ __('interface.skip_to_content') }} </a>
<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-navigation" aria-label="{{ __('interface.main_navigation') }}">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="admin-brand-logo"><img src="{{ asset('images/luqya-sham-logo.png') }}" alt="" width="1536" height="1024"></span>
            <span><strong>{{ __('messages.app_name') }}</strong><small> {{ __('interface.admin_workspace') }} </small></span>
        </a>
        <div class="admin-nav-caption"> {{ __('interface.administration') }} </div>
        <nav class="admin-nav" aria-label="{{ __('interface.administration_sections') }}">
            <x-nav/>
        </nav>
        <div class="admin-sidebar-bottom">
            <div class="admin-purpose"><i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i><strong> {{ __('interface.every_return_starts_a_new_story') }} </strong><p> {{ __('interface.a_safer_place_to_reunite_lost_belongings_with') }} </p></div>
            <a href="{{ route('home') }}" class="admin-site-link"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> {{ __('interface.visit_website') }} </a>
            <span class="admin-sidebar-note">{{ __('messages.app_name') }} · {{ __('interface.admin_panel') }}</span>
        </div>
    </aside>
    <div class="admin-workspace">
        <header class="admin-topbar">
            <div class="admin-topbar-start">
                <button class="admin-menu-button admin-icon-button" type="button" aria-label="{{ __('interface.open_admin_navigation') }}" aria-controls="admin-navigation" aria-expanded="false" data-admin-menu><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
                <a href="{{ route('admin.dashboard') }}" class="admin-breadcrumb-home"> {{ __('interface.administration_b95f94') }} </a><span class="admin-breadcrumb-divider" aria-hidden="true">/</span><span>@yield('title', __('interface.dashboard'))</span>
            </div>
            <div class="admin-topbar-actions">
                <span class="admin-date"><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ now()->format('Y / m / d') }}</span>
                <div class="admin-account"><span class="admin-avatar" aria-hidden="true">{{ mb_substr(auth('admin')->user()->name, 0, 1) }}</span><span><strong>{{ auth('admin')->user()->name }}</strong><small>{{ auth('admin')->user()->super_admin ? __('interface.super_admin') : __('interface.admin_with_limited_permissions') }}</small></span></div>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="admin-icon-button admin-logout" aria-label="{{ __('interface.log_out') }}" title="{{ __('interface.log_out') }}"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i></button></form>
            </div>
        </header>
        <main id="admin-content" class="admin-content" tabindex="-1">
            <div class="admin-page-heading"><div><p class="admin-page-kicker">{{ __('messages.app_name') }} / {{ __('interface.admin_workspace') }}</p><h1>@yield('title', __('interface.dashboard'))</h1><p>@yield('description', __('interface.manage_the_platform_and_keep_track_of_what'))</p></div><a href="{{ route('home') }}" class="admin-button admin-button-secondary"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> {{ __('interface.view_website') }} </a></div>
            @if(session('success'))<div class="admin-alert admin-alert-success" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>{{ session('success') }}</div>@endif
            @if(session('error'))<div class="admin-alert admin-alert-error" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>{{ session('error') }}</div>@endif
            @yield('content')
        </main>
        <footer class="admin-footer"><span>{{ __('messages.app_name') }} · {{ __('interface.footer_tagline') }}</span><span> {{ __('interface.administration') }} </span></footer>
    </div>
</div>
@include('admin.partials.scripts')
@stack('scripts')
<x-interface-translations />
</body>
</html>
