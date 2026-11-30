<?php

namespace App\Actions\Profile;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class SaveUserProfile
{
    public function save(User $user, array $attributes, ?UploadedFile $photo = null): void
    {
        $oldPhoto = $user->avatar;
        $newPhoto = null;
        try {
            if ($photo !== null) {
                $newPhoto = $photo->store('avatars', 'public');
                if ($newPhoto === false) {
                    throw new RuntimeException(__('security.upload_failed'));
                }
                $attributes['avatar'] = $newPhoto;
            }
            DB::transaction(fn () => $user->fill($attributes)->save());
        } catch (Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }
            throw $exception;
        }
        if ($newPhoto && $oldPhoto && $oldPhoto !== $newPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }
    }
}
