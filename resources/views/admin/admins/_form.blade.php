<x-form.field name="name" label="{{ __('interface.employee_name') }}" :value="$admin->name" maxlength="255" required />
<x-form.field name="email" type="email" label="{{ __('interface.email_address') }}" :value="$admin->email" dir="ltr" maxlength="255" required />
<x-form.field name="password" type="password" label="{{ __('interface.password') }}" autocomplete="new-password"
    :required="!$admin->exists" :hint="$admin->exists ? __('interface.leave_blank_to_keep_the_current_password') : null" />
<x-form.field name="password_confirmation" type="password" label="{{ __('interface.confirm_password') }}" autocomplete="new-password" :required="!$admin->exists" />
<x-form.field name="status" type="select" label="{{ __('interface.account_status') }}">
    <option value="active" @selected(old('status', $admin->status) === 'active')> {{ __('interface.active') }} </option>
    <option value="inactive" @selected(old('status', $admin->status) === 'inactive')> {{ __('interface.inactive') }} </option>
</x-form.field>
@if(auth('admin')->user()->super_admin)
    <div class="site-field">
        <input type="hidden" name="super_admin" value="0">
        <label for="admin-super-admin">
            <input id="admin-super-admin" type="checkbox" name="super_admin" value="1" @checked(old('super_admin', $admin->super_admin))> {{ __('interface.super_admin_all_permissions_without_role_restrictions') }} </label>
        @error('super_admin')<p class="admin-field-error">{{ $message }}</p>@enderror
    </div>
@endif
<fieldset class="site-field">
    <legend class="site-field-label"> {{ __('interface.roles') }} </legend>
    <p> {{ __('interface.the_account_receives_the_permissions_allowed_by_its') }} </p>
    <input type="hidden" name="roles_present" value="1">
    @forelse($roles as $role)
        <label for="admin-role-{{ $role->id }}">
            <input id="admin-role-{{ $role->id }}" type="checkbox" name="roles[]" value="{{ $role->id }}"
                @checked(in_array($role->id, old('roles', $admin->roles->modelKeys())))>
            {{ $role->name }}
        </label>
    @empty
        <p> {{ __('interface.no_roles_yet_create_a_role_and_set') }} </p>
    @endforelse
    @error('roles')<p class="admin-field-error">{{ $message }}</p>@enderror
    @error('roles.*')<p class="admin-field-error">{{ $message }}</p>@enderror
</fieldset>
