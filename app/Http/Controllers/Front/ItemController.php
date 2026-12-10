<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Region;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::active()->with(['category', 'region', 'images', 'user']);

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }
        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }
        if ($regionId = $request->input('region')) {
            $query->where('region_id', $regionId);
        }

        $items = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::active()->get();
        $regions = Region::where('is_active', true)->get();

        return view('front.items.index', compact('items', 'categories', 'regions'));
    }

    public function show(Item $item)
    {
        $this->authorize('view', $item);
        $item->increment('views_count');
        $item->load(['category', 'region', 'images', 'user']);

        $related = Item::active()
            ->with(['images', 'region'])
            ->where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->latest()->take(4)->get();

        $ownershipClaim = auth()->check() ? $item->ownershipClaims()->where('user_id', auth()->id())->first() : null;
        $canContact = auth()->check() && $item->allowsContactFor(auth()->id());
        $pendingClaims = auth()->id() === $item->user_id ? $item->ownershipClaims()->where('status', 'pending')->where('question', $item->verification_question)->count() : 0;

        return response()->view('front.items.show', compact('item', 'related', 'ownershipClaim', 'canContact', 'pendingClaims'))
            ->header('Cache-Control', 'private, no-store');
    }
}
