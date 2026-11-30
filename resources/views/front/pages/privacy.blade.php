@extends('layouts.app')

@section('title', __('pages.privacy'))

@section('content')
<div class="bg-primary-600 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3"> {{ __('pages.privacy') }} </h1>
        <p class="text-white/80">{{ __('pages.last_updated') }} {{ date('Y-m-d') }}</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="site-surface bg-white rounded-xl shadow-sm p-8 space-y-6 text-gray-700 leading-relaxed">
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3"> {{ __('pages.privacy_collection') }} </h2>
            <p> {{ __('pages.privacy_collection_help') }} </p>
        </section>
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3"> {{ __('pages.privacy_usage') }} </h2>
            <p> {{ __('pages.privacy_usage_help') }} </p>
        </section>
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3"> {{ __('pages.privacy_protection') }} </h2>
            <p> {{ __('pages.privacy_protection_help') }} </p>
        </section>
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3"> {{ __('pages.privacy_rights') }} </h2>
            <p> {{ __('pages.privacy_rights_help') }} </p>
        </section>
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-3"> {{ __('pages.privacy_contact') }} </h2>
            <p> {{ __('pages.privacy_contact_help') }} </p>
        </section>
    </div>
</div>
@endsection
