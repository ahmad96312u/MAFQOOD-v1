@extends('layouts.admin')
@section('title', __('interface.admin_account_details'))
@section('content')
<section class="admin-panel">
    <h2>{{ $admin->name }}</h2>
    <p dir="ltr">{{ $admin->email }}</p>
    <p>{{ $admin->super_admin ? __('interface.super_admin') : __('interface.admin_with_limited_permissions') }}</p>
    <p>{{ $admin->status === 'active' ? __('interface.active') : __('interface.inactive') }}</p>
    <p>{{ __('interface.roles_list', ['roles' => $admin->roles->pluck('name')->implode(', ') ?: __('interface.no_roles_assigned')]) }}</p>
    @can('admins.update')
        @if($admin->canBeManagedBy(auth('admin')->user()))
            <a class="admin-button" href="{{ route('admin.admins.edit', $admin) }}"> {{ __('interface.edit_account') }} </a>
        @endif
    @endcan
    <a class="admin-button admin-button-secondary" href="{{ route('admin.admins.index') }}"> {{ __('interface.back_to_admins') }} </a>
</section>
@endsection
