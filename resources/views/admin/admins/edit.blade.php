@extends('layouts.admin')
@section('title', __('interface.edit_admin_account'))
@section('content')
<div class="max-w-2xl">
    <a class="admin-button admin-button-secondary mb-4" href="{{ route('admin.admins.index') }}"> {{ __('interface.back_to_admins') }} </a>
    @if($errors->any())
        <div class="admin-alert admin-alert-error" role="alert" tabindex="-1" data-admin-errors>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('admin.admins.update', $admin) }}" method="POST" class="admin-panel space-y-4">
        @csrf
        @method('PUT')
        @include('admin.admins._form')
        <button type="submit" class="admin-button"> {{ __('interface.save_changes') }} </button>
    </form>
</div>
@endsection
