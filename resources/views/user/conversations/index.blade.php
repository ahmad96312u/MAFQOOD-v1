@extends('layouts.app')
@section('title', __('interface.messages'))
@section('content')
<div class="inbox">
    <header class="inbox-header">
        <div>
            <span class="inbox-icon" aria-hidden="true"><i class="fa-regular fa-comments"></i></span>
            <h1> {{ __('interface.your_messages') }} </h1>
            <p> {{ __('interface.follow_up_with_report_authors_and_continue_your') }} </p>
        </div>
        <a href="{{ route('items.index') }}" class="inbox-browse"> {{ __('interface.browse_reports') }} <i class="fa-solid fa-arrow-left" aria-hidden="true"></i></a>
    </header>
    <section class="inbox-panel" aria-label="{{ __('interface.inbox') }}">
        <form method="GET" action="{{ route('conversations.index') }}" class="inbox-toolbar">
            <label class="inbox-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="q" maxlength="120" value="{{ $q }}" aria-label="{{ __('interface.search_by_person_or_item_name') }}" placeholder="{{ __('interface.person_or_item_name') }}">
            </label>
            <label class="inbox-unread"><input type="checkbox" name="unread" value="1" @checked(request('unread'))> {{ __('interface.unread') }} </label>
            <button type="submit"> {{ __('interface.search') }} </button>
            @if($q !== '' || request('unread'))<a href="{{ route('conversations.index') }}"> {{ __('interface.clear') }} </a>@endif
        </form>
        <div class="inbox-list-heading"><h2> {{ __('interface.conversations') }} </h2><span>{{ __('interface.conversations_count', ['count' => $conversations->total()]) }}</span></div>
        @forelse($conversations as $conv)
            @php
                $other = $conv->otherUser(auth()->id());
                $latest = $conv->latestMessage;
                $item = $conv->item;
            @endphp
            <a href="{{ route('conversations.show', $conv) }}" class="inbox-conversation {{ $conv->unread_count ? 'has-unread' : '' }}">
                <span class="inbox-avatar" aria-hidden="true">
                    @if($other->avatar)<img src="{{ $other->avatarUrl() }}" alt="">@else{{ \Illuminate\Support\Str::substr($other->name, 0, 1) }}@endif
                </span>
                <div class="inbox-copy">
                    <div class="inbox-row"><strong>{{ $other->name }}</strong><time>{{ $conv->last_message_at?->diffForHumans() }}</time></div>
                    <span class="inbox-item">{{ $item?->title ?? __('interface.deleted_report') }}</span>
                    <p>@if($latest && (int) $latest->sender_id === (int) auth()->id())<span> {{ __('interface.you_b5bc36') }} </span>@endif{{ $latest?->body ?? __('interface.open_the_conversation_to_start_chatting') }}</p>
                </div>
                <div class="inbox-trailing">
                    @if($conv->unread_count)<span class="inbox-count" aria-label="{{ __('interface.unread_count', ['count' => $conv->unread_count]) }}">{{ $conv->unread_count }}</span>@endif
                    @if($image = $item?->images->first())<img src="{{ asset('storage/' . $image->path) }}" alt="" loading="lazy">@else<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>@endif
                </div>
            </a>
        @empty
            <div class="inbox-empty">
                <i class="fa-regular fa-envelope-open" aria-hidden="true"></i>
                <h2>{{ $q || request('unread') ? __('interface.no_conversations_match_these_filters') : __('interface.your_conversation_starts_here') }}</h2>
                <p> {{ __('interface.open_a_report_and_message_its_author_your') }} </p>
                <a href="{{ route('items.index') }}"> {{ __('interface.view_reports') }} </a>
            </div>
        @endforelse
        <div class="p-4">{{ $conversations->links() }}</div>
    </section>
</div>
@endsection