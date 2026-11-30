@extends('layouts.admin')

@section('title', __('interface.create_role'))

@section('content')
    @include('admin.roles._styles')
    @php $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.'); @endphp

    <div class="rp-card">
        <div class="rp-card-head">
            <h1> {{ __('interface.create_role') }} </h1>
            <a class="rp-btn rp-btn-secondary" href="{{ route($namePrefix.'roles.index') }}"> {{ __('interface.back') }} </a>
        </div>
        <div class="rp-card-body">
            <form method="POST" action="{{ route($namePrefix.'roles.store') }}">
                @csrf
                @include('admin.roles._form')
                <div class="rp-footer-actions">
                    <button type="submit" class="rp-btn rp-btn-primary"> {{ __('interface.create_role') }} </button>
                    <a class="rp-btn rp-btn-secondary" href="{{ route($namePrefix.'roles.index') }}"> {{ __('interface.cancel') }} </a>
                </div>
            </form>
        </div>
    </div>
@endsection
