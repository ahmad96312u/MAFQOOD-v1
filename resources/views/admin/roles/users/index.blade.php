@extends('layouts.admin')

@section('title', __('interface.assign_admins'))

@section('content')
@include('admin.roles._styles')
    @php $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.'); @endphp

    <div class="rp-card">
        <div class="rp-card-head">
            <h1> {{ __('interface.assign_roles') }} </h1>
            <form method="GET" action="{{ route($namePrefix.'users.index') }}" class="rp-search">
                <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('interface.search_name_email') }}">
                <button type="submit" class="rp-btn rp-btn-secondary"> {{ __('interface.search') }} </button>
            </form>
        </div>

        @if ($users->isEmpty())
            <div class="rp-empty"> {{ __('interface.no_users') }} </div>
        @else
            <table class="rp-table">
                <thead>
                    <tr>
                        <th> {{ __('interface.admins') }} </th>
                        <th> {{ __('interface.roles') }} </th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name ?? ('#'.$user->getKey()) }}</strong>
                                @if (! empty($user->email))
                                    <div style="color:var(--rp-muted);font-size:0.85rem;">{{ $user->email }}</div>
                                @endif
                            </td>
                            <td>
                                @if($user->canBeManagedBy(auth('admin')->user()))
                                <form method="POST" action="{{ route($namePrefix.'users.update', $user->getKey()) }}" id="user-roles-{{ $user->getKey() }}">
                                    @csrf
                                    @method('PUT')
                                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                                        @forelse ($roles as $role)
                                            <label class="rp-choice" style="padding:6px 10px;">
                                                <input
                                                    type="checkbox"
                                                    name="roles[]"
                                                    value="{{ $role->id }}"
                                                    @checked($user->roles->contains('id', $role->id))
                                                >
                                                {{ $role->name }}
                                            </label>
                                        @empty
                                            <span class="rp-chip"> {{ __('interface.no_roles') }} </span>
                                        @endforelse
                                    </div>
                                </form>
                                @else
                                    <span>{{ $user->roles->pluck('name')->implode('، ') ?: __('interface.super_admin') }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($roles->isNotEmpty() && $user->canBeManagedBy(auth('admin')->user()))
                                    <button type="submit" form="user-roles-{{ $user->getKey() }}" class="rp-btn rp-btn-primary rp-btn-sm"> {{ __('interface.save') }} </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="padding:14px 20px;border-top:1px solid var(--rp-line);">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
