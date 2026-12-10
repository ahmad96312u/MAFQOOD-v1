<?php

namespace App\Actions\Items;

use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class SaveItem
{
    public function save(User $owner, array $attributes, array $images = [], ?Item $item = null, array $removeImages = []): Item
    {
        $storedPaths = [];
        try {
            [$saved, $removed] = DB::transaction(function () use ($owner, $attributes, $images, $item, $removeImages, &$storedPaths) {
                $item = $item ? Item::whereKey($item->id)->lockForUpdate()->firstOrFail() : new Item(['user_id' => $owner->id, 'status' => 'active']);
                $removed = $item->images()->whereKey($removeImages)->get();
                if ($removed->count() !== count($removeImages)) {
                    throw ValidationException::withMessages(['remove_images' => __('validation.exists', ['attribute' => __('interface.current_photos')])]);
                }
                if ($item->images()->count() - $removed->count() + count($images) > 5) {
                    throw ValidationException::withMessages(['images' => __('interface.up_to_5_photos_in_total_delete_an')]);
                }
                $item->fill($attributes)->save();
                if ($removed->isNotEmpty()) {
                    $item->images()->whereKey($removed->modelKeys())->delete();
                }
                $position = ($item->images()->max('sort_order') ?? -1) + 1;
                foreach ($images as $image) {
                    $path = $image->store('items', 'public');
                    if ($path === false) {
                        throw new RuntimeException(__('security.upload_failed'));
                    }
                    $storedPaths[] = $path;
                    $item->images()->create(['path' => $path, 'sort_order' => $position++]);
                }

                return [$item, $removed];
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);
            throw $exception;
        }

        if ($removed->isNotEmpty()) {
            $paths = $removed->pluck('path')->merge($removed->pluck('thumb_path'))->filter()->unique()->values()->all();
            DB::afterCommit(fn () => Storage::disk('public')->delete($paths));
        }

        return $saved;
    }
}
