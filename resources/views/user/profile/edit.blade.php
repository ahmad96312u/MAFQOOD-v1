@extends('layouts.app')
@section('title', __('interface.profile'))

@section('content')
<div class="bg-primary-600 text-white py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <h1 class="text-3xl font-bold"> {{ __('interface.profile') }} </h1>
        <p class="text-white/80 mt-1"> {{ __('interface.your_personal_information_and_account_security_in_one') }} </p>
    </div>
</div>

<div class="profile-page max-w-6xl mx-auto px-4 sm:px-6 py-8">
    @if($errors->any())
        <div role="alert" tabindex="-1" data-site-errors class="profile-error-summary">
            <strong> {{ __('interface.unable_to_save_changes_check_these_fields') }} </strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="profile-sections">
        <section class="profile-card site-surface" aria-labelledby="profile-details-title">
            <header class="profile-section-header">
                <span class="profile-section-icon" aria-hidden="true"><i class="fa-regular fa-user"></i></span>
                <div><h2 id="profile-details-title"> {{ __('interface.personal_information') }} </h2><p> {{ __('interface.update_your_name_photo_and_contact_information') }} </p></div>
            </header>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="profile-form">
                @csrf @method('PUT')
                <div class="profile-avatar-editor">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatarUrl() }}" width="76" height="76" class="profile-avatar" alt="{{ __('interface.your_profile_photo') }}">
                    @else
                        <span class="profile-avatar profile-avatar-initial" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    @endif
                    <x-form.field name="avatar" label="{{ __('interface.profile_photo') }}" type="file" accept="image/*" hint="{{ __('interface.optional_image_up_to_2_mb') }}" data-site-upload />
                </div>

                <x-form.field name="name" label="{{ __('interface.full_name') }}" :value="auth()->user()->name" autocomplete="name" maxlength="255" required />
                <x-form.field name="email" label="{{ __('interface.email_address') }}" type="email" :value="auth()->user()->email" dir="ltr" hint="{{ __('interface.the_email_linked_to_your_account_cannot_currently') }}" disabled />
                <x-form.field name="phone" label="{{ __('interface.phone_number') }}" type="tel" :value="auth()->user()->phone" autocomplete="tel" maxlength="20" dir="ltr" placeholder="+963 …" />
                <x-form.field name="region_id" label="{{ __('interface.region') }}" type="select">
                    <option value=""> {{ __('interface.choose_region') }} </option>
                    @foreach($regions as $region)
                        <option value="{{ $region->id }}" @selected(old('region_id', auth()->user()->region_id) == $region->id)>{{ $region->name }}</option>
                    @endforeach
                </x-form.field>

                <footer class="profile-form-footer">
                    <span> {{ __('interface.save_your_changes_when_finished') }} </span>
                    <button type="submit" class="profile-save-button"><i class="fa-solid fa-check" aria-hidden="true"></i> {{ __('interface.save_information') }} </button>
                </footer>
            </form>
        </section>

        <section class="profile-card site-surface" aria-labelledby="profile-security-title">
            <header class="profile-section-header">
                <span class="profile-section-icon profile-section-icon-gold" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
                <div><h2 id="profile-security-title"> {{ __('interface.account_security') }} </h2><p> {{ __('interface.change_your_password_to_keep_your_account_secure') }} </p></div>
            </header>

            <form method="POST" action="{{ route('profile.password') }}" class="profile-form">
                @csrf @method('PUT')
                <x-form.field name="current_password" label="{{ __('interface.current_password') }}" type="password" autocomplete="current-password" required />
                <x-form.field name="password" label="{{ __('interface.new_password') }}" type="password" autocomplete="new-password" minlength="8" hint="{{ __('interface.use_at_least_8_characters_and_choose_a') }}" required />
                <x-form.field name="password_confirmation" label="{{ __('interface.confirm_new_password') }}" type="password" autocomplete="new-password" minlength="8" required />
                <div class="profile-security-note"><i class="fa-solid fa-lock" aria-hidden="true"></i><p> {{ __('interface.never_share_your_password_or_reuse_it_on') }} </p></div>
                <footer class="profile-form-footer">
                    <button type="submit" class="profile-save-button profile-save-button-gold"><i class="fa-solid fa-key" aria-hidden="true"></i> {{ __('interface.update_password') }} </button>
                </footer>
            </form>
        </section>
    </div>
</div>
@endsection
