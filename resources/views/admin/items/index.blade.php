@extends('layouts.admin')

@section('title', __('interface.manage_items'))

@section('description', __('interface.review_lost_and_found_items_their_statuses_and'))

@section('content')
<x-flash-message/>
<div class="admin-resource-intro"><i class="fa-solid fa-box-open" aria-hidden="true"></i><div><strong> {{ __('interface.every_belonging_in_its_place') }} </strong><p> {{ __('interface.review_lost_and_found_items_their_statuses_and') }} </p></div></div>

<div class="admin-filter-panel bg-white rounded-xl shadow-sm p-4 mb-4">
    <div class="admin-section-heading"><div><h2> {{ __('interface.search_and_filter') }} </h2><p> {{ __('interface.search_by_title_or_narrow_the_results_by') }} </p></div></div>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
        <div class="admin-filter-field">
            <label for="filter-q"> {{ __('interface.search_by_item_title') }} </label>
            <input id="filter-q" type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('interface.search_by_title') }}"
               class="border border-gray-300 rounded-lg px-3 py-2.5 text-sm"></div>

        <div class="admin-filter-field">
            <label for="filter-type"> {{ __('interface.item_type') }} </label>
            <select id="filter-type" name="type" class="border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
            <option value=""> {{ __('interface.all_types') }} </option>
            <option value="lost" {{ request('type') === 'lost' ? 'selected' : '' }}> {{ __('interface.lost') }} </option>
            <option value="found" {{ request('type') === 'found' ? 'selected' : '' }}> {{ __('interface.found') }} </option>
        </select>
        </div>

        <div class="admin-filter-field">
            <label for="filter-status"> {{ __('interface.item_status') }} </label>
            <select id="filter-status" name="status" class="border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
            <option value=""> {{ __('interface.all_statuses') }} </option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}> {{ __('interface.active') }} </option>
            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}> {{ __('interface.returned_c0b87b') }} </option>
            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}> {{ __('interface.closed') }} </option>
            <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}> {{ __('interface.hidden') }} </option>
        </select>
        </div>

        <div class="admin-filter-field">
            <label for="filter-category"> {{ __('interface.item_category') }} </label>
            <select id="filter-category" name="category" class="border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
            <option value=""> {{ __('interface.all_categories') }} </option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->translatedName() }}</option>
            @endforeach
        </select>
        </div>

        <div class="admin-filter-actions">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-semibold text-sm transition">
            <i class="fa-solid fa-search ml-1" aria-hidden="true"></i> {{ __('interface.search') }} </button>
        <a href="{{ route('admin.items.index') }}" class="admin-button admin-button-secondary"> {{ __('interface.clear_filters') }} </a>
        </div>
    </form>
</div>

<div class="admin-table-scroll bg-white rounded-xl shadow-sm overflow-hidden" role="region" aria-label="{{ __('interface.items_table') }}" tabindex="0">
    <table class="w-full text-sm">
        <caption class="admin-table-caption"> {{ __('interface.items') }} <small>{{ __('interface.results_count', ['count' => number_format($items->total())]) }}</small></caption>
        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
            <tr>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.item') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.type') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.status') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.owner') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.actions') }} </th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3 px-4">
                        <a href="{{ route('admin.items.show', $item) }}" class="font-medium hover:text-primary-600 line-clamp-1">
                            {{ $item->title }}
                        </a>
                        <div class="text-xs text-gray-500">{{ $item->category->translatedName() }}</div>
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold text-white {{ $item->type === 'lost' ? 'bg-red-500' : 'bg-green-500' }}">
                            {{ $item->type === 'lost' ? __('interface.lost') : __('interface.found') }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <span class="text-xs">{{ $item->status_label }}</span>
                    </td>
                    <td class="py-3 px-4 text-xs">{{ $item->user->name }}</td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            @canAbility('items.update')
                            <a aria-label="{{ __('interface.edit') }}" href="{{ route('admin.items.edit', $item) }}" class="text-blue-600 hover:text-blue-700">
                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                            </a>
                            @endcanAbility
                            @canAbility('items.view')
                            <a aria-label="{{ __('interface.view_item_on_website') }}" href="{{ route('items.show', $item) }}" target="_blank" class="text-gray-600 hover:text-gray-700">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </a>
                            @endcanAbility
                            @canAbility('items.delete')
                            <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm(@js(__('interface.delete_this_item')))" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700" aria-label="{{ __('interface.delete') }}">
                                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                            @endcanAbility
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-10 text-gray-400"> {{ __('interface.no_matching_items_try_different_search_filters') }} </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="flex justify-center mt-4">
    {{ $items->links() }}
</div>

@endsection
