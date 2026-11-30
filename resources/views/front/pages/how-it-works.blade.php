@extends('layouts.app')

@section('title', __('pages.how'))

@section('content')
<div class="bg-primary-600 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3">{{ __('pages.how_title', ['app' => __('messages.app_name')]) }}</h1>
        <p class="text-white/80"> {{ __('pages.how_intro') }} </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12 space-y-6">
    <div class="site-surface bg-white rounded-xl shadow-sm p-6 flex gap-4 items-start">
        <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center flex-shrink-0 text-xl font-bold">1</div>
        <div>
            <h2 class="text-lg font-bold mb-2"> {{ __('pages.step_register') }} </h2>
            <p class="text-gray-600"> {{ __('pages.step_register_help') }} </p>
        </div>
    </div>
    <div class="site-surface bg-white rounded-xl shadow-sm p-6 flex gap-4 items-start">
        <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center flex-shrink-0 text-xl font-bold">2</div>
        <div>
            <h2 class="text-lg font-bold mb-2"> {{ __('pages.step_post') }} </h2>
            <p class="text-gray-600"> {{ __('pages.step_post_help') }} </p>
        </div>
    </div>
    <div class="site-surface bg-white rounded-xl shadow-sm p-6 flex gap-4 items-start">
        <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center flex-shrink-0 text-xl font-bold">3</div>
        <div>
            <h2 class="text-lg font-bold mb-2"> {{ __('pages.step_contact') }} </h2>
            <p class="text-gray-600"> {{ __('pages.step_contact_help') }} </p>
        </div>
    </div>
    <div class="site-surface bg-white rounded-xl shadow-sm p-6 flex gap-4 items-start">
        <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center flex-shrink-0 text-xl font-bold">4</div>
        <div>
            <h2 class="text-lg font-bold mb-2"> {{ __('pages.step_return') }} </h2>
            <p class="text-gray-600"> {{ __('pages.step_return_help') }} </p>
        </div>
    </div>

    <div class="text-center pt-6">
        <a href="{{ route('register') }}" class="inline-block bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-semibold transition"> {{ __('pages.start_free') }} </a>
    </div>
</div>
@endsection