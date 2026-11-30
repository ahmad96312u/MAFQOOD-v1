<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SaveAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        $actor = $this->user('admin');
        $target = $this->route('admin');

        return $actor && $actor->can($target ? 'admins.update' : 'admins.create')
            && (! $target || $target->canBeManagedBy($actor))
            && (! $this->boolean('super_admin') || $actor->super_admin);
    }

    public function rules(): array
    {
        $target = $this->route('admin');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins')->ignore($target)],
            'password' => [$target ? 'nullable' : 'required', 'confirmed', Password::defaults()],
            'roles' => ['sometimes', 'array'],
            'roles.*' => ['integer', 'distinct', Rule::exists(config('role-permession.tables.roles'), 'id')],
            'super_admin' => ['sometimes', 'boolean'],
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->boolean('roles_present')) {
            $this->merge(['roles' => $this->input('roles', [])]);
        }
    }
}
