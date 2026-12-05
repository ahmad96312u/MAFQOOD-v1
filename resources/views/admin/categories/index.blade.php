@extends('layouts.admin')

@section('title', __('interface.manage_categories'))

@section('description', __('interface.manage_report_categories_and_their_order_to_make'))

@section('content')
<x-flash-message/>
<div class="admin-resource-intro"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><div><strong> {{ __('interface.organized_for_easier_discovery') }} </strong><p> {{ __('interface.manage_report_categories_and_their_order_to_make') }} </p></div></div>

<div class="flex justify-end mb-4">
    @canAbility('categories.create')
        <a href="{{ route('admin.categories.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-lg font-semibold transition">
            <i class="fa-solid fa-plus ml-1" aria-hidden="true"></i> {{ __('interface.new_category') }} </a>
    @endcanAbility
</div>


<div class="admin-table-scroll bg-white rounded-xl shadow-sm overflow-hidden" role="region" aria-label="{{ __('interface.categories_table') }}" tabindex="0">
    <table class="w-full text-sm">
        <caption class="admin-table-caption"> {{ __('interface.categories') }} <small>{{ __('interface.results_count', ['count' => number_format($categories->total())]) }}</small></caption>
        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
            <tr>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.icon') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.name') }} </th>
                <th scope="col" class="text-right py-3 px-4">Slug</th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.item_count') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.status') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.actions') }} </th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $item)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3 px-4">
                        <div class="w-10 h-10 bg-primary-50 text-primary-600 rounded-full flex items-center justify-center">
                            <i class="fa-solid {{ $item->icon ?? 'fa-box' }}" aria-hidden="true"></i>
                        </div>
                    </td>
                    <td class="py-3 px-4">
                        <div class="font-medium">{{ $item->getTranslation('name') }}</div>
                        <div class="text-xs text-gray-500">{{ $item->translatedName('en') }}</div>
                    </td>
                    <td class="py-3 px-4 text-xs text-gray-500 font-mono">{{ $item->slug }}</td>
                    <td class="py-3 px-4 text-xs">{{ $item->items_count }}</td>
                    <td class="py-3 px-4">
                        @if($item->is_active)
                            <span class="text-green-600 text-xs"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ __('interface.active') }} </span>
                        @else
                            <span class="text-red-600 text-xs"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> {{ __('interface.disabled') }} </span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            @canAbility('categories.update')
                                <a href="{{ route('admin.categories.edit', $item) }}" class="text-blue-600 hover:text-blue-700" aria-label="{{ __('interface.edit') }}">
                                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                </a>
                            @endcanAbility
                            @canAbility('categories.delete')
                                <form method="POST" action="{{ route('admin.categories.destroy', $item) }}" onsubmit="return confirm(@js(__('interface.delete_this_category')))" class="inline">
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
                <tr><td colspan="6" class="text-center py-10 text-gray-400"> {{ __('interface.no_categories_yet_add_the_first_using_new') }} </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="flex justify-center mt-4">
    {{ $categories->links() }}
</div>

@endsection
