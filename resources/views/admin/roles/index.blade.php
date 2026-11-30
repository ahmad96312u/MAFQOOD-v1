@extends('layouts.admin')

@section('title', __('interface.roles'))

@section('content')
@include('admin.roles._styles')
<x-flash-message/>
    <div class="rp-card">
        <div class="rp-card-head">
            <h1 class="rp-card-title"> {{ __('interface.roles') }} </h1>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                @canAbility('roles.update')
                    <a class="rp-btn rp-btn-secondary" href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.') . 'users.index') }}">
                        Assign roles
                    </a>
                @endcanAbility
                @canAbility('roles.create')
                    <a class="rp-btn rp-btn-primary" href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.') . 'roles.create') }}"> {{ __('interface.new_role') }} </a>
                @endcanAbility
            </div>
        </div>

        @if ($roles->isEmpty())
            <div class="rp-empty"> {{ __('interface.no_roles') }} </div>
        @else
            <table class="rp-table">
                <thead>
                    <tr>
                        <th> {{ __('interface.name') }} </th>
                        <th> {{ __('interface.permissions') }} </th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td>{{ __('interface.configured_permissions', ['count' => $role->abilities_count]) }}</td>
                            <td>
                                <div class="rp-actions">
                                    @canAbility('roles.update')
                                        <a class="rp-btn rp-btn-secondary rp-btn-sm"
                                           href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.edit', $role) }}"> {{ __('interface.edit') }} </a>
                                    @endcanAbility
                                    @canAbility('roles.delete')
                                        <form method="POST"
                                              action="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.destroy', $role) }}"
                                              onsubmit="return confirm(@js(__('interface.confirm_delete_role')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rp-btn rp-btn-danger rp-btn-sm"> {{ __('interface.delete') }} </button>
                                        </form>
                                    @endcanAbility
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
