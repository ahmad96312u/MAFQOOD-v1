@extends('layouts.app')

@section('title', __('pages.faq'))

@section('content')
<div class="bg-primary-600 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3"> {{ __('pages.faq') }} </h1>
        <p class="text-white/80"> {{ __('pages.faq_intro') }} </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12 space-y-4">
    @php
        $faqs = [
            ['q' => __('pages.faq_free'), 'a' => __('pages.faq_free_answer', ['app' => __('messages.app_name')])],
            ['q' => __('pages.faq_owner'), 'a' => __('pages.faq_owner_answer')],
            ['q' => __('pages.faq_found'), 'a' => __('pages.faq_found_answer')],
            ['q' => __('pages.faq_private'), 'a' => __('pages.faq_private_answer')],
            ['q' => __('pages.faq_report'), 'a' => __('pages.faq_report_answer')],
            ['q' => __('pages.faq_returned'), 'a' => __('pages.faq_returned_answer')],
        ];
    @endphp

    @foreach($faqs as $faq)
        <details class="site-surface bg-white rounded-xl shadow-sm p-5 group cursor-pointer">
            <summary class="flex items-center justify-between font-semibold text-gray-900 list-none">
                <span>{{ $faq['q'] }}</span>
                <i class="fa-solid fa-chevron-down text-gray-400 group-open:rotate-180 transition" aria-hidden="true"></i>
            </summary>
            <p class="text-gray-600 mt-3 leading-relaxed">{{ $faq['a'] }}</p>
        </details>
    @endforeach
</div>
@endsection