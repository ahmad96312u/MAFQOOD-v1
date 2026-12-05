<div>
    <label for="admin-name" class="block text-sm font-medium text-gray-700 mb-1">
        {{ __('interface.arabic_name') }} </label>
    <input id="admin-name" type="text" name="name" value="{{ old('name', $category->name) }}" required
        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 outline-none"
        @if ($errors->has('name')) aria-invalid="true" aria-describedby="admin-name-error" @endif>
    @error('name')
        <p id="admin-name-error" class="admin-field-error">{{ $message }}</p>
    @enderror
</div>

<x-multira-translations group="categories" field="name" label="{{ __('interface.category_name_translation') }}"
    :model="$category" />

<div>
    <label for="admin-slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
    <input id="admin-slug" type="text" value="{{ $category->slug }}"
        @if ( !empty($category->slug)) disabled @endif
        class="w-full border border-gray-200 bg-gray-50 rounded-lg px-4 py-2.5 text-gray-500 font-mono text-sm">
    @if ( !empty($category->slug))
        <p class="text-xs text-gray-500 mt-1"> {{ __('interface.the_slug_cannot_be_changed') }} </p>
    @endif
</div>

<div>
    <label for="admin-icon" class="block text-sm font-medium text-gray-700 mb-1"> {{ __('interface.icon') }}
    </label>
    <input id="admin-icon" type="text" name="icon" value="{{ old('icon', $category->icon) }}"
        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 font-mono text-sm"
        @if ($errors->has('icon')) aria-invalid="true" aria-describedby="admin-icon-error" @endif dir="ltr">
    @error('icon')
        <p id="admin-icon-error" class="admin-field-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="admin-sort_order" class="block text-sm font-medium text-gray-700 mb-1">
        {{ __('interface.display_order') }} </label>
    <input id="admin-sort_order" type="number" name="sort_order"
        value="{{ old('sort_order', $category->sort_order) }}" min="0"
        class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
        @if ($errors->has('sort_order')) aria-invalid="true" aria-describedby="admin-sort_order-error" @endif>
    @error('sort_order')
        <p id="admin-sort_order-error" class="admin-field-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
        <span class="text-sm"> {{ __('interface.active') }} </span>
    </label>
</div>

<div class="flex gap-3 pt-4 border-t border-gray-100">
    <button type="submit"
        class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
        <i class="fa-solid fa-check ml-2" aria-hidden="true"></i> {{ __('interface.save') }} </button>
    <a href="{{ route('admin.categories.index') }}"
        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition">
        {{ __('interface.cancel') }} </a>
</div>
