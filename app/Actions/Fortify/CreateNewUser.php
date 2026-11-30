<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        $data = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'phone' => ['nullable', 'string', 'max:20'],
            'region_id' => ['nullable', 'integer', Rule::exists('regions', 'id')->where('is_active', true)],
            'district' => ['nullable', 'string', 'max:120'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => $this->passwordRules(),
        ], [], [
            'father_name' => __('interface.fathers_name'), 'birth_date' => __('interface.date_of_birth'),
            'region_id' => __('interface.governorate'), 'district' => __('interface.area_neighborhood'), 'avatar' => __('interface.profile_photo'),
        ])->validate();

        $avatar = null;
        try {
            if (! empty($data['avatar'])) {
                $avatar = $data['avatar']->store('avatars', 'public');
                if ($avatar === false) {
                    throw new \RuntimeException(__('interface.unable_to_save_the_profile_photo_please_try'));
                }
            }

            return DB::transaction(function () use ($data, $avatar) {
                $user = User::create([
                    'name' => $data['name'], 'father_name' => $data['father_name'],
                    'birth_date' => $data['birth_date'], 'email' => $data['email'],
                    'phone' => $data['phone'] ?? null, 'region_id' => $data['region_id'] ?? null,
                    'district' => $data['district'] ?? null, 'avatar' => $avatar,
                    'password' => Hash::make($data['password']), 'locale' => app()->getLocale(),
                ]);

                return $user;
            });
        } catch (\Throwable $exception) {
            if ($avatar) {
                Storage::disk('public')->delete($avatar);
            }
            throw $exception;
        }
    }
}
