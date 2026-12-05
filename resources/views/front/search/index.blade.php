@extends('layouts.app')

@section('title', __('website.browse_reports'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-8 sm:py-12">
    <header class="mb-6 rounded-3xl bg-brand px-6 py-7 text-white sm:px-9">
        <h1 class="text-3xl font-extrabold sm:text-4xl"> {{ __('website.browse_reports') }} </h1>
        <p class="mt-2 text-sm text-[#e1eee6]"> {{ __('website.search_help') }} </p>
    </header>

@php
    $regionOptions = ['' => __('website.all_regions')];

    foreach ($regions as $region) {
        $regionOptions[$region->id] = $region->getTranslation('name');
    }

    $categoryOptions = ['' => __('website.all_categories')];

    foreach ($categories as $category) {
        $categoryOptions[$category->id] = $category->translatedName();
    }

    $fields = [
        'type' => [__('website.report_type'), ['' => __('website.all'), 'lost' => __('website.lost'), 'found' => __('website.found')]],
        'region' => [__('website.region'), $regionOptions],
        'category' => [__('website.category'), $categoryOptions],
        'status' => [__('website.report_status'), ['active' => __('website.active'), 'resolved' => __('website.resolved'), 'closed' => __('website.closed'), 'all' => __('website.all_statuses')]],
        'sort' => [__('website.sort'), ['latest' => __('website.newest_posts'), 'event_latest' => __('website.newest_events'), 'oldest' => __('website.oldest_posts')]],
    ];

    $inputClass = 'min-h-11 w-full rounded-xl border border-[#ccd8ce] bg-[#fffefa] px-3 py-2 text-sm text-brand-ink focus:border-brand-focus focus:outline-2 focus:outline-brand-focus';
@endphp


    <form method="GET" action="{{ route('items.index') }}" class="mb-7 rounded-2xl border border-[#dedfd3] bg-white p-4 sm:p-6">
        @if($filterErrors->any())
            <ul role="alert" class="mb-4 rounded-xl bg-red-50 p-3 text-sm text-red-800">
                @foreach($filterErrors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif

        <label class="mb-4 block text-sm font-bold text-brand">
            <span class="mb-1.5 block"> {{ __('website.query') }} </span>
            <input type="search" name="q" maxlength="120" value="{{ $q }}" placeholder="{{ __('website.query_example') }}" class="{{ $inputClass }}">
        </label>


        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($fields as $key => [$label, $options])
                <label class="text-sm font-bold text-brand">
                    <span class="mb-1.5 block">{{ $label }}</span>
                    <select name="{{ $key }}" class="{{ $inputClass }}">

                        @foreach($options as $value => $option)
                            <option value="{{ $value }}" @selected((string) ($filters[$key] ?? array_key_first($options)) === (string) $value)>{{ $option }}</option>
                        @endforeach

                    </select>
                </label>
            @endforeach

            @foreach(['date_from' => __('website.date_from'), 'date_to' => __('website.date_to')] as $key => $label)
                <label class="text-sm font-bold text-brand">
                    <span class="mb-1.5 block">{{ $label }}</span>
                    <input type="date" name="{{ $key }}" value="{{ $filters[$key] ?? '' }}" class="{{ $inputClass }}">
                </label>
            @endforeach
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-4">
            <button type="submit" class="min-h-11 rounded-full bg-brand px-6 text-sm font-bold text-white hover:bg-brand-hover"> {{ __('website.show_results') }} </button>
            <a href="{{ route('items.index') }}" class="text-sm font-bold text-brand underline"> {{ __('website.clear_filters') }} </a>
        </div>
    </form>

    @unless($filterErrors->any())
        <h2 class="mb-4 text-xl font-extrabold text-brand">{{ __('interface.results_count', ['count' => $items->total()]) }} @if($q !== '') {{ __('interface.results_for', ['query' => $q]) }} @endif</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
            @forelse($items as $item)
                <x-item-card :item="$item" :show-event-date="true" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#adc4b8] bg-[#fffefa] p-8 text-center">
                    <p class="font-bold text-brand"> {{ __('website.no_results') }} </p>
                    <p class="mt-2 text-sm text-brand-muted"> {{ __('website.broaden_search') }} </p>
                    <a href="{{ route('items.index') }}" class="mt-3 inline-block text-sm font-bold text-brand underline"> {{ __('website.view_active') }} </a>
                </div>
            @endforelse
        </div>
        <div class="mt-7">{{ $items->links() }}</div>
    @endunless
</div>
@endsection

