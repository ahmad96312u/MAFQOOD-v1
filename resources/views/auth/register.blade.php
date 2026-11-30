@extends('layouts.guest')
@section('title', __('interface.create_an_account'))
@section('content')
<div class="signup-intro">
    <span class="signup-symbol" aria-hidden="true"><i class="fa-solid fa-hand-holding-heart"></i></span>
    <h1> {{ __('interface.lets_help_lost_belongings_find_their_owners') }} </h1>
    <p> {{ __('interface.create_an_account_to_post_reports_and_contact') }} </p>
</div>
@if($errors->any())
    <div role="alert" tabindex="-1" data-site-errors class="signup-error-summary"> {{ __('interface.review_the_highlighted_fields_below_to_complete_registration') }} </div>
@endif
<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="signup-form signup-registration">
    @csrf
    <fieldset class="signup-section">
        <legend> {{ __('interface.personal_information') }} </legend>
        <p class="signup-section-description"> {{ __('interface.your_name_fathers_name_and_date_of_birth') }} </p>
        <x-form.field name="name" label="{{ __('interface.full_name') }}" autocomplete="name" maxlength="255" placeholder="{{ __('interface.for_example_mohammad_ahmad') }}" required />
        <x-form.field name="father_name" label="{{ __('interface.fathers_name') }}" maxlength="255" placeholder="{{ __('interface.fathers_name') }}" required />
        <x-form.field name="birth_date" label="{{ __('interface.date_of_birth') }}" type="date" autocomplete="bday" :max="now()->toDateString()" required />
    </fieldset>

    <fieldset class="signup-section">
        <legend> {{ __('interface.account_information') }} </legend>
        <x-form.field name="email" label="{{ __('interface.email_address') }}" type="email" autocomplete="email" dir="ltr" maxlength="255" placeholder="name@example.com" required />
        <x-form.field name="phone" label="{{ __('interface.phone_number_optional') }}" type="tel" autocomplete="tel" dir="ltr" maxlength="20" placeholder="+963 9XX XXX XXX" />
        <x-form.field name="password" label="{{ __('interface.password') }}" type="password" autocomplete="new-password" minlength="8" hint="{{ __('interface.use_at_least_8_characters') }}" required />
        <x-form.field name="password_confirmation" label="{{ __('interface.confirm_password') }}" type="password" autocomplete="new-password" minlength="8" required />
    </fieldset>

    <fieldset class="signup-section">
        <legend> {{ __('interface.location_and_photo') }} <small> {{ __('interface.optional') }} </small></legend>
        <p class="signup-section-description"> {{ __('interface.you_can_leave_these_fields_blank_and_create') }} </p>
        <x-form.field name="region_id" label="{{ __('interface.governorate') }}" type="select" autocomplete="address-level1">
            <option value=""> {{ __('interface.choose_governorate') }} </option>
            @foreach($governorates as $governorate)
                <option value="{{ $governorate->id }}" @selected(old('region_id') == $governorate->id)>{{ $governorate->name }}</option>
            @endforeach
        </x-form.field>
        <x-form.field name="district" label="{{ __('interface.area_neighborhood') }}" autocomplete="address-level2" maxlength="120" placeholder="{{ __('interface.for_example_al_mazzeh') }}" hint="{{ __('interface.enter_the_area_or_neighborhood_without_your_full') }}" />
        <x-form.field name="avatar" label="{{ __('interface.profile_photo') }}" type="file" accept="image/jpeg,image/png,image/webp" hint="{{ __('interface.jpg_png_or_webp_up_to_2_mb') }}" data-site-upload />
    </fieldset>
    <p class="signup-privacy"> {{ __('interface.learn_how_we_use_your_information_in_our') }} <a href="{{ route('privacy') }}"> {{ __('interface.privacy_policy') }} </a>.</p>
    <button type="submit" class="signup-submit"> {{ __('interface.create_account') }} <i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
    <p class="signup-login"> {{ __('interface.already_have_an_account') }} <a href="{{ route('login') }}"> {{ __('interface.log_in') }} </a></p>
</form>
@endsection
