<?php

namespace App\Http\Controllers\User;

use App\Actions\Profile\SaveUserProfile;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdatePasswordRequest;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Models\Region;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $regions = Region::where('is_active', true)->get();

        return view('user.profile.edit', compact('regions'));
    }

    public function update(UpdateProfileRequest $request, SaveUserProfile $saveProfile)
    {
        $user = Auth::user();

        $data = $request->validated();

        unset($data['avatar']);
        $saveProfile->save($user, $data, $request->file('avatar'));

        return back()->with('success', __('messages.profile_updated'));
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        Auth::user()->update(['password' => Hash::make($request->validated('password'))]);

        return back()->with('success', __('messages.password_updated'));
    }
}
