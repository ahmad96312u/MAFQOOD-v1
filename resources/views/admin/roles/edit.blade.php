@extends('layouts.admin')

@section('title', __('interface.edit_role'))

@section('content')
@include('admin.roles._styles')
    @php $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.'); @endphp

    <div class="rp-card">
        <div class="rp-card-head">
            <h1>{{ __('interface.edit_role') }}: {{ $role->name }}</h1>
            <a class="rp-btn rp-btn-secondary" href="{{ route($namePrefix.'roles.index') }}"> {{ __('interface.back') }} </a>
        </div>
        <div class="rp-card-body">
            <form method="POST" action="{{ route($namePrefix.'roles.update', $role) }}">
                @csrf
                @method('PUT')
                @include('admin.roles._form')
                <div class="rp-footer-actions">
                    <button type="submit" class="rp-btn rp-btn-primary"> {{ __('interface.save_changes') }} </button>
                    <a class="rp-btn rp-btn-secondary" href="{{ route($namePrefix.'roles.index') }}"> {{ __('interface.cancel') }} </a>
                </div>
            </form>
        </div>
    </div>
@endsection
