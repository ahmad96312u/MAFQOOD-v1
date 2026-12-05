<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        Gate::authorize('categories.view');
        $categories = Category::withCount('items')->orderBy('sort_order')->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        Gate::authorize('categories.create');

        return view('admin.categories.create',[ 'category'=>new Category()]);
    }

    public function store(SaveCategoryRequest $request)
    {
        $data = $request->validated();

        $data['name'] = $data['name'];
        $data['slug'] = Str::slug($data['name']).'-'.Str::random(4);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', __('interface.category_created'));
    }

    public function edit(Category $category)
    {
        Gate::authorize('categories.update');

        return view('admin.categories.edit', compact('category'));
    }

    public function update(SaveCategoryRequest $request, Category $category)
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        // $data['name_en'] = $data['name_en'] ?? $category->name_en ?? $data['name_ar'];

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', __('interface.category_updated'));
    }

    public function destroy(Category $category)
    {
        Gate::authorize('categories.delete');
        if ($category->items()->count() > 0) {
            return back()->with('error', __('interface.a_category_containing_items_cannot_be_deleted'));
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', __('interface.category_deleted'));
    }
}
