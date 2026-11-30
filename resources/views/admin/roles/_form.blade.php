@php
    $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.');
@endphp
@if($errors->any())
    <div class="admin-alert admin-alert-error" role="alert" tabindex="-1" data-admin-errors>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="rp-field">
    <label for="name"> {{ __('interface.role_name') }} </label>
    <input id="name" type="text" name="name" value="{{ old('name', $role->name ?? '') }}" required maxlength="255" placeholder="{{ __('interface.role_name_example') }}">
</div>

<div class="rp-field">
    <label> {{ __('interface.permissions') }} </label>
    <p style="margin:0 0 12px;color:var(--rp-muted);font-size:0.92rem;"> {{ __('interface.choose_allow_deny_or_not_set_an_explicit') }} </p>

    @foreach ($grouped as $group => $abilities)
        <div class="rp-group">
            <div class="rp-group-title">{{ $group }}</div>
            @foreach ($abilities as $code => $label)
                @php
                    $current = old('abilities', $selected)[$code] ?? 'inherit';
                @endphp
                <div class="rp-ability">
                    <div>
                        <strong>{{ __($label) }}</strong>
                        <span class="rp-ability-code">{{ $code }}</span>
                    </div>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="allow" @checked($current === 'allow')> {{ __('interface.allow') }} </label>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="deny" @checked($current === 'deny')> {{ __('interface.deny') }} </label>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="inherit" @checked($current === 'inherit')> {{ __('interface.not_set') }} </label>
                </div>
            @endforeach
        </div>
    @endforeach

    @if (empty($grouped))
        <div class="rp-empty">
            No abilities in <code>config/role-permession.php</code>. Add your catalog there first.
        </div>
    @endif
</div>
