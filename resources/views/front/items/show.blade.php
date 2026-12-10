@extends('layouts.app')

@section('title', $item->getTranslation('title'))

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- Breadcrumb --}}
    <nav aria-label="{{ __('interface.breadcrumb_navigation') }}" class="text-sm text-gray-500 mb-4">
        <a href="{{ route('home') }}" class="hover:text-primary-600"> {{ __('interface.home') }} </a>
        <span class="mx-2">/</span>
        <a href="{{ route('items.index', ['type' => $item->type]) }}" class="hover:text-primary-600">
            {{ $item->type === 'lost' ? __('interface.lost_items') : __('interface.found_items') }}
        </a>
        <span class="mx-2">/</span>
        <span class="text-gray-700">{{ $item->getTranslation('title') }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Images --}}
            <div class="site-detail-gallery site-surface bg-white rounded-xl shadow-sm overflow-hidden">
                @if($item->images->isNotEmpty())
                    <div class="aspect-video bg-gray-100">
                        <img id="main-image" src="{{ asset('storage/' . $item->images->first()->path) }}"
                             alt="{{ $item->getTranslation('title') }}" width="1200" height="675" class="w-full h-full object-cover">
                    </div>
                    @if($item->images->count() > 1)
                        <div class="site-gallery-thumbs" role="group" aria-label="{{ __('interface.report_photos') }}">
                            @foreach($item->images as $img)
                                <button type="button" class="site-gallery-thumb" data-site-thumbnail="{{ asset('storage/' . $img->path) }}" aria-label="{{ __('interface.view_image', ['number' => $loop->iteration]) }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><img src="{{ asset('storage/' . $img->path) }}" alt="" width="80" height="72" loading="lazy"></button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="aspect-video bg-gray-100 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-image text-6xl" aria-hidden="true"></i>
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="site-surface bg-white rounded-xl shadow-sm p-6">
                <div class="site-detail-title flex items-start justify-between mb-4">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold text-white mb-2 {{ $item->type === 'lost' ? 'bg-red-500' : 'bg-green-500' }}">
                            {{ $item->type === 'lost' ? __('interface.lost') : __('interface.found') }}
                        </span>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $item->getTranslation('title') }}</h1>
                    </div>
                    <span class="text-sm text-gray-400">{{ $item->created_at->diffForHumans() }}</span>
                </div>

                <div class="site-detail-meta flex flex-wrap gap-4 text-sm text-gray-600 mb-6">
                    <span><i class="fa-solid fa-tag ml-1 text-primary-600" aria-hidden="true"></i> {{ $item->category->getTranslation('name') }}</span>
                    @if($item->region)
                        <span><i class="fa-solid fa-location-dot ml-1 text-primary-600" aria-hidden="true"></i> {{ $item->region->getTranslation('name') }}</span>
                    @endif
                    @if($item->event_date)
                        <span><i class="fa-solid fa-calendar ml-1 text-primary-600" aria-hidden="true"></i> {{ $item->event_date->format('Y-m-d') }}</span>
                    @endif
                    <span><i class="fa-solid fa-eye ml-1 text-primary-600" aria-hidden="true"></i> {{ __('interface.views_count', ['count' => $item->views_count]) }}</span>
                </div>

                @include('items.partials.extra-details')

                <h2 class="font-bold text-lg mb-2"> {{ __('interface.description') }} </h2>
                <p class="site-description text-gray-700 whitespace-pre-line leading-relaxed">{{ $item->getTranslation('description') }}</p>

                @if($item->location_description)
                    <h2 class="font-bold text-lg mt-6 mb-2"> {{ __('interface.loss_discovery_location') }} </h2>
                    <p class="text-gray-700">{{ $item->location_description }}</p>
                @endif

                @if($item->status !== 'active')
                    <div class="mt-6 bg-primary-50 border border-primary-100 text-brand px-4 py-3 rounded-lg">
                        <i class="fa-solid fa-circle-check ml-2" aria-hidden="true"></i> {{ __('interface.report_status_db8f61') }} <strong>{{ $item->status_label }}</strong>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">

            {{-- Owner --}}
            <div class="site-owner site-surface bg-white rounded-xl shadow-sm p-6">
                <h2 class="font-bold text-gray-900 mb-4"> {{ __('interface.report_author') }} </h2>
                <div class="flex items-center gap-3 mb-4">
                    @if($item->user->avatar)<img src="{{ $item->user->avatarUrl() }}" class="w-12 h-12 rounded-full object-cover" alt="">@else<span class="site-avatar-fallback w-12 h-12" aria-hidden="true">{{ mb_substr($item->user->name, 0, 1) }}</span>@endif
                    <div>
                        <div class="font-semibold text-gray-900">{{ $item->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ __('interface.member_since', ['date' => $item->user->created_at->format('Y-m-d')]) }}</div>
                    </div>
                </div>

                @auth
                    @if(auth()->id() !== $item->user_id)
                        @if($canContact)
                            @if($item->type === 'found')<p class="ownership-approved"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ __('interface.your_ownership_claim_was_approved_contact_is_now') }} </p>@endif
                        <form method="POST" action="{{ route('conversations.store') }}" class="space-y-2">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <label for="site-contact-body" class="block text-sm font-bold text-brand"> {{ __('interface.your_message_to_the_report_author') }} </label>
                            <textarea @error('body') aria-invalid="true" aria-describedby="contact-body-error" @enderror id="site-contact-body" name="body" rows="3" required minlength="2" maxlength="2000"
                                      placeholder="{{ __('interface.write_a_message_to_the_report_author') }}"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 outline-none">{{ is_string(old('body')) ? old('body') : '' }}</textarea>
                            @error('body')<p id="contact-body-error" class="site-field-error" role="alert">{{ $message }}</p>@enderror
                            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 rounded-lg transition">
                                <i class="fa-solid fa-paper-plane ml-2" aria-hidden="true"></i> {{ __('interface.send_a_message') }} </button>
                        </form>


                            @if($item->whatsapp_phone)
                                <a href="{{ route('items.whatsapp', $item) }}" target="_blank" rel="noopener noreferrer" class="ownership-whatsapp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> {{ __('interface.contact_on_whatsapp') }} </a>
                            @endif
                        @else
                            @include('items.partials.ownership-gate')
                        @endif

                        <a href="{{ route('reports.create', $item) }}" class="block text-center text-sm text-red-600 hover:underline mt-3">
                            <i class="fa-solid fa-flag ml-1" aria-hidden="true"></i> {{ __('interface.report_inappropriate_content') }} </a>
                    @else
                        <div class="space-y-2">
                            @if($item->type === 'found')
                                <a href="{{ route('ownership-claims.index', $item) }}" class="ownership-owner-link"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> {{ __('interface.pending_claims', ['count' => $pendingClaims]) }}</a>
                                @if(blank($item->verification_question))<p class="ownership-status"> {{ __('interface.add_an_ownership_verification_question_by_editing_the') }} </p>@endif
                            @endif
                            <a href="{{ route('items.edit', $item) }}" class="block text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2.5 rounded-lg transition">
                                <i class="fa-solid fa-pen ml-2" aria-hidden="true"></i> {{ __('interface.edit_report') }} </a>
                            <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm(@js(__('interface.are_you_sure_you_want_to_delete_this_27ff2d')))">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full text-red-600 hover:bg-red-50 font-semibold py-2.5 rounded-lg transition">
                                    <i class="fa-solid fa-trash ml-2" aria-hidden="true"></i> {{ __('interface.delete_report') }} </button>
                            </form>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block text-center bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 rounded-lg transition"> {{ __('interface.log_in_to_contact') }} </a>
                @endauth
            </div>

            {{-- Related --}}
            @if($related->isNotEmpty())
                <div class="site-surface bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-900 mb-4"> {{ __('interface.similar_reports') }} </h2>
                    <div class="space-y-3">
                        @foreach($related as $rel)
                            <a href="{{ route('items.show', $rel) }}" class="flex gap-3 hover:bg-gray-50 p-2 -mx-2 rounded-lg transition">
                                <img src="{{ $rel->first_image_url }}" class="w-16 h-16 rounded-lg object-cover" alt="">
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium text-sm text-gray-900 line-clamp-1">{{ $rel->getTranslation('title') }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $rel->created_at->diffForHumans() }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
