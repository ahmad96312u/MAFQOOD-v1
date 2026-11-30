@extends('layouts.app')

@section('title', __('interface.notifications'))

@section('content')

<div class="bg-primary-600 text-white py-10">
    <div class="max-w-4xl mx-auto px-4 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold"> {{ __('interface.notifications') }} </h1>
            <p class="text-white/80 mt-1">{{ __('interface.notifications_count', ['count' => $notifications->total()]) }}</p>
        </div>
        @if(auth()->user()->unreadNotifications->count() > 0)
            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                @csrf
                <button type="submit" class="bg-white text-primary-700 hover:bg-gray-100 px-4 py-2 rounded-lg text-sm font-semibold transition">
                    <i class="fa-solid fa-check-double ml-1" aria-hidden="true"></i> {{ __('interface.mark_all_as_read') }} </button>
            </form>
        @endif
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-8">
    @if($notifications->isEmpty())
        <div class="site-surface bg-white rounded-xl shadow-sm p-12 text-center">
            <i class="fa-solid fa-bell-slash text-6xl text-gray-300 mb-4" aria-hidden="true"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2"> {{ __('interface.no_notifications') }} </h3>
            <p class="text-gray-500"> {{ __('interface.notifications_will_appear_here_when_they_arrive') }} </p>
        </div>
    @else
        <div class="site-surface bg-white rounded-xl shadow-sm divide-y divide-gray-100 overflow-hidden">
            @foreach($notifications as $notif)
                @php
                    $data = $notif->data;
                    $notificationUrl = match ($data['type'] ?? '') {
                        'new_message' => route('conversations.show', $data['conversation_id'] ?? 0),
                        'item_status' => route('items.show', $data['item_id'] ?? 0),
                        'ownership_claim' => ($data['for_owner'] ?? false) ? route('ownership-claims.index', $data['item_id']) : route('items.show', $data['item_id']),
                        default => null,
                    };
                @endphp
                <div data-notification-card class="p-4 hover:bg-gray-50 transition {{ $notif->read_at ? '' : 'bg-primary-50/50' }}">

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0
                            {{ ($data['type'] ?? '') === 'new_message' ? 'bg-accent-100 text-accent-600' : '' }}
                            {{ ($data['type'] ?? '') === 'item_status' ? 'bg-primary-100 text-brand' : '' }}
                            {{ ($data['type'] ?? '') === 'report_status' ? 'bg-red-100 text-red-600' : '' }}
                            {{ ($data['type'] ?? '') === 'ownership_claim' ? 'bg-primary-100 text-brand' : '' }}
                        ">
                            @if(($data['type'] ?? '') === 'new_message')
                                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            @elseif(($data['type'] ?? '') === 'item_status')
                                <i class="fa-solid fa-box" aria-hidden="true"></i>
                            @elseif(($data['type'] ?? '') === 'ownership_claim')
                                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                            @elseif(($data['type'] ?? '') === 'report_status')
                                <i class="fa-solid fa-flag" aria-hidden="true"></i>
                            @else
                                <i class="fa-solid fa-bell" aria-hidden="true"></i>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0 cursor-pointer" data-notification-read="{{ route('notifications.read', $notif->id) }}" data-notification-destination="{{ $notificationUrl }}">
                            @if(($data['type'] ?? '') === 'new_message')
                                <p class="text-sm text-gray-800">
                                    <strong>{{ $data['sender_name'] ?? __('interface.user_4b9ba4') }}</strong> {{ __('interface.sent_you_a_new_message') }} </p>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ $data['body'] ?? '' }}</p>
                                <a data-notification-read="{{ route('notifications.read', $notif->id) }}" href="{{ route('conversations.show', $data['conversation_id'] ?? 0) }}"
                                   class="inline-block text-xs text-primary-600 hover:underline mt-2"> {{ __('interface.view_conversation') }} </a>
                            @elseif(($data['type'] ?? '') === 'item_status')
                                <p class="text-sm text-gray-800"> {{ __('interface.the_status_of_your_report') }} <strong>{{ $data['title'] ?? '' }}</strong> {{ __('interface.to') }} <strong>{{ \App\Support\NotificationText::body($data) }}</strong>
                                </p>
                                <a data-notification-read="{{ route('notifications.read', $notif->id) }}" href="{{ route('items.show', $data['item_id'] ?? 0) }}"
                                   class="inline-block text-xs text-primary-600 hover:underline mt-2"> {{ __('interface.view_report') }} </a>
                            @elseif(($data['type'] ?? '') === 'ownership_claim')
                                <p class="text-sm text-brand">{{ \App\Support\NotificationText::body($data) }}</p>
                                <a data-notification-read="{{ route('notifications.read', $notif->id) }}" href="{{ ($data['for_owner'] ?? false) ? route('ownership-claims.index', $data['item_id']) : route('items.show', $data['item_id']) }}" class="inline-block text-xs text-brand underline mt-2"> {{ __('interface.view_claim') }} </a>
                            @elseif(($data['type'] ?? '') === 'report_status')
                                <p class="text-sm text-gray-800"> {{ __('interface.the_status_was_updated_for_report_number') }} <strong>#{{ $data['report_id'] ?? '' }}</strong> {{ __('interface.to_8ab803') }} <strong>{{ $data['status'] ?? '' }}</strong>
                                </p>
                            @else
                                <p class="text-sm text-gray-800"> {{ __('interface.new_notification') }} </p>
                            @endif

                            <div class="text-xs text-gray-400 mt-2">{{ $notif->created_at->diffForHumans() }}</div>
                        </div>

                        @if(!$notif->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-primary-600 hover:text-primary-700 text-sm" title="{{ __('interface.mark_as_read') }}">
                                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-center mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

@endsection