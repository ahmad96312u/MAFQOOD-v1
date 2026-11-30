@extends('layouts.guest')
@section('title', __('interface.log_in'))
@section('content')
<x-language-switcher admin />
<div class="signup-intro">
    <span class="signup-symbol" aria-hidden="true"><i class="fa-solid fa-door-open"></i></span>
    <h1> {{ __('interface.luqya_al_sham_admin_login') }} </h1>
    <p> {{ __('interface.enter_your_admin_account_details_to_access_the') }} </p>
</div>
@if($errors->any())
    <div id="login-error" role="alert" class="signup-error-summary">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.login.store') }}" class="signup-form">
    @csrf
    <div>
        <label for="login-email"> {{ __('interface.email_address') }} </label>
        <div class="signup-field">
            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
            <input id="login-email" type="email" name="email" value="{{ old('email') }}" autocomplete="username"
                   dir="ltr" maxlength="255" required placeholder="name@example.com"
                   @if($errors->any()) aria-describedby="login-error" @endif>
        </div>
    </div>

    <div>
        <label for="login-password"> {{ __('interface.password') }} </label>
        <div class="signup-field">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <input id="login-password" type="password" name="password" autocomplete="current-password" required
                   placeholder="{{ __('interface.enter_your_account_password') }}" @if($errors->any()) aria-describedby="login-error" @endif>
            <button type="button" data-password-toggle="login-password" aria-label="{{ __('interface.show_password') }}" aria-pressed="false">
                <i class="fa-regular fa-eye" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="login-options">
        <label for="login-remember"><input id="login-remember" type="checkbox" name="remember" value="1" @checked(old('remember'))> {{ __('interface.remember_me') }} </label>
        <span> {{ __('interface.to_recover_access_ask_a_super_admin_to') }} </span>
    </div>

    <button type="submit" class="signup-submit"> {{ __('interface.log_in') }} <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
    </button>


    <a href="{{ route('home') }}" class="login-home"> {{ __('interface.back_to_home') }} </a>
</form>
@endsection
