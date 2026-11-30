@extends('layouts.app')

@section('title', __('interface.report_inappropriate_content'))

@section('content')

<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="site-surface bg-white rounded-xl shadow-sm p-6">

        <div class="mb-6">
            <a href="{{ route('items.show', $item) }}" class="text-sm text-gray-500 hover:text-primary-600">
                <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i> {{ __('interface.back_to_report_655b6d') }} </a>
            <h1 class="text-2xl font-bold text-gray-900 mt-3"> {{ __('interface.report_inappropriate_content') }} </h1>
            <p class="text-gray-500 text-sm mt-1"> {{ __('interface.help_us_maintain_content_quality') }} </p>
        </div>

        {{-- Item preview --}}
        <div class="bg-gray-50 rounded-lg p-3 mb-6 flex items-center gap-3">
            <img src="{{ $item->first_image_url }}" class="w-16 h-16 rounded-lg object-cover" alt="">
            <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 line-clamp-1">{{ $item->title }}</div>
                <div class="text-xs text-gray-500">{{ $item->user->name }}</div>
            </div>
        </div>

        @if($errors->any())
            <div role="alert" tabindex="-1" data-site-errors class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('reports.store', $item) }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2"> {{ __('interface.report_reason_c99847') }} </label>
                <div class="space-y-2">
                    @php
                        $reasons = [
                            'spam' => __('interface.spam_or_unwanted_messages'),
                            'fraud' => __('interface.fraud_or_scam'),
                            'wrong_category' => __('interface.wrong_category'),
                            'offensive' => __('interface.offensive_or_inappropriate_content'),
                            'duplicate' => __('interface.duplicate_report'),
                            'other' => __('interface.other_reason'),
                        ];
                    @endphp
                    @foreach($reasons as $value => $label)
                        <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition {{ old('reason') === $value ? 'bg-primary-50 border-primary-300' : '' }}">
                            <input type="radio" name="reason" value="{{ $value }}" required {{ old('reason') === $value ? 'checked' : '' }}>
                            <span class="text-sm">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="site-details" class="block text-sm font-medium text-gray-700 mb-1"> {{ __('interface.additional_details_optional') }} </label>
            <textarea id="site-details" @if($errors->has('details')) aria-invalid="true" aria-describedby="site-details-error" @endif name="details" rows="4" placeholder="{{ __('interface.explain_the_problem_in_more_detail') }}"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 outline-none">{{ old('details') }}</textarea>
            @error('details')<p id="site-details-error" class="site-field-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                    <i class="fa-solid fa-flag ml-2" aria-hidden="true"></i> {{ __('interface.submit_report') }} </button>
                <a href="{{ route('items.show', $item) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition"> {{ __('interface.cancel') }} </a>
            </div>
        </form>
    </div>
</div>

@endsection