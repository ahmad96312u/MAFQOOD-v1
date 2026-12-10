<?php

namespace App\Http\Controllers\User;

use App\Actions\Items\SaveItem;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function create()
    {
        $categories = Category::active()->get();
        $regions = Region::where('is_active', true)->get();

        return view('user.items.create', compact('categories', 'regions'));
    }

    public function store(ItemRequest $request, SaveItem $saveItem)
    {
        $item = $saveItem->save($request->user(), $request->safe()->except(['images', 'remove_images']), $request->file('images', []));

        return redirect()->route('items.show', $item)->with('success', __('messages.item_created'));
    }

    public function edit(Item $item)
    {
        $this->authorize('update', $item);
        $categories = Category::active()->get();
        $regions = Region::where('is_active', true)->get();
        $item->load('images');

        return view('user.items.edit', compact('item', 'categories', 'regions'));
    }

    public function update(ItemRequest $request, Item $item, SaveItem $saveItem)
    {
        $saveItem->save($request->user(), $request->safe()->except(['images', 'remove_images']), $request->file('images', []), $item, $request->validated('remove_images', []));

        return redirect()->route('items.show', $item)->with('success', __('messages.item_updated'));
    }

    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);
        $item->delete();

        return redirect()->route('items.index')->with('success', __('messages.item_deleted'));
    }

    public function updateStatus(Request $request, Item $item)
    {
        $data = $request->validate([
            'status' => 'required|in:active,resolved,closed',
        ]);
        DB::transaction(function () use ($item, $data) {
            $current = Item::whereKey($item)->lockForUpdate()->firstOrFail();
            $this->authorize('changeStatus', $current);
            $current->update($data);
        });

        return back()->with('success', __('messages.item_status_updated'));
    }

    public function destroyImage(Request $request, Item $item, int $imageId, SaveItem $saveItem)
    {
        $this->authorize('update', $item);
        $item->images()->findOrFail($imageId);
        $saveItem->save($request->user(), [], [], $item, [$imageId]);

        return back()->with('success', __('messages.image_deleted'));
    }
}
