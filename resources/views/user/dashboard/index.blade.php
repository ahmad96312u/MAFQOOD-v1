@extends('layouts.app')
@section('title', __('interface.my_reports'))
@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-8">
    <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm text-brand-muted">{{ __('interface.welcome_name', ['name' => auth()->user()->name]) }}</p><h1 class="mt-1 text-3xl font-extrabold text-brand sm:text-4xl"> {{ __('interface.all_your_reports_in_one_place') }} </h1><p class="mt-2 text-sm text-brand-muted"> {{ __('interface.follow_replies_update_details_and_mark_the_item') }} </p></div>
        <a href="{{ route('items.create') }}" class="rounded-full bg-brand px-5 py-3 text-sm font-bold text-white"> {{ __('interface.post_a_report') }} </a>
    </header>
    <div class="mb-7 grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach([[__('interface.all_my_reports'), $stats['total'], route('dashboard')], [__('interface.active_reports'), $stats['active'], route('dashboard', ['status' => 'active'])], [__('interface.returned'), $stats['resolved'], route('dashboard', ['status' => 'resolved'])], [__('interface.unread_messages'), $stats['unread_messages'], route('conversations.index', ['unread' => 1])]] as [$label, $count, $url])
            <a href="{{ $url }}" class="rounded-2xl border border-[#d5dfd1] bg-[#fffefa] p-5 transition-colors hover:bg-[#eaf2e5]"><span class="block text-3xl font-extrabold text-brand">{{ $count }}</span><span class="mt-2 block text-xs font-bold text-brand-muted">{{ $label }}</span></a>
        @endforeach
    </div>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <section aria-labelledby="my-reports-title">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 id="my-reports-title" class="text-xl font-extrabold text-brand"> {{ __('interface.my_reports') }} </h2>
                <form method="GET" action="{{ route('dashboard') }}" class="flex gap-2">
                    <select name="status" aria-label="{{ __('interface.report_status') }}" class="rounded-xl border border-[#cbd9cc] bg-white px-3 py-2 text-sm">
                        @foreach(['' => __('interface.all_statuses'), 'active' => __('interface.active'), 'resolved' => __('interface.returned_3e8da6'), 'closed' => __('interface.closed'), 'hidden' => __('interface.hidden')] as $value => $label)<option value="{{ $value }}" @selected(request('status', '') === $value)>{{ $label }}</option>@endforeach
                    </select>
                    <button class="rounded-xl bg-[#e3eddd] px-3 text-sm font-bold text-brand"> {{ __('interface.view') }} </button>
                </form>
            </div>
            <div class="grid gap-3">
                @forelse($items as $item)
                    <article class="rounded-2xl border border-[#d5dfd1] bg-[#fffefa] p-4 sm:p-5">
                        <div class="flex items-start gap-4">
                            <a href="{{ route('items.show', $item) }}" aria-label="{{ $item->title }}" class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-xl bg-[#e8efe2] text-[#50836b]">
                                @if($image = $item->images->first())<img src="{{ asset('storage/'.$image->path) }}" class="size-full object-cover" alt="" loading="lazy">@else<i class="fa-solid fa-box-open" aria-hidden="true"></i>@endif
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="mb-2 flex flex-wrap gap-2 text-xs font-bold">
                                    <span class="rounded-full bg-[#e7eee2] px-2 py-1 text-brand">{{ $item->type_label }}</span>
                                    <span class="rounded-full border border-[#dedfd3] px-2 py-1 text-brand-muted">{{ $item->status_label }}</span>
                                </div>
                                <h3 class="font-extrabold text-brand-ink"><a href="{{ route('items.show', $item) }}">{{ $item->title }}</a></h3>
                                <p class="mt-1 text-xs leading-6 text-brand-muted">{{ $item->region?->name }} · {{ __('interface.posted_ago', ['time' => $item->created_at->diffForHumans()]) }}</p>
                            </div>
                        </div>
                        @if($item->images->isEmpty())<p class="mt-3 rounded-lg bg-[#f7efd9] px-3 py-2 text-xs text-[#756035]"> {{ __('interface.add_a_clear_photo_to_make_the_item') }} </p>@endif
                        <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-[#e6e9de] pt-3 text-sm font-bold text-brand">
                            @if($item->type === 'found')<a href="{{ route('ownership-claims.index', $item) }}" class="rounded-lg border border-[#cbd9cc] px-3 py-2"> {{ __('interface.ownership_claims') }} </a>@endif
                            <a href="{{ route('items.edit', $item) }}" class="rounded-lg border border-[#cbd9cc] px-3 py-2"> {{ __('interface.edit_details') }} </a>
                            @if($item->status === 'active')
                                <form method="POST" action="{{ route('items.status', $item) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="resolved">
                                    <button class="rounded-lg bg-[#e3eddd] px-3 py-2"> {{ __('interface.item_returned') }} </button>
                                </form>
                            @endif
                            <a href="{{ route('items.show', $item) }}" class="underline"> {{ __('interface.view_report') }} </a>
                            <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm(@js(__('interface.are_you_sure_you_want_to_delete_this')))">
                                @csrf @method('DELETE')
                                <button class="px-2 py-2 text-xs text-[#a94736]"> {{ __('interface.delete') }} </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#b5cbb9] bg-white p-8 text-center"><p class="font-bold text-brand-ink"> {{ __('interface.no_reports_in_this_section') }} </p><a href="{{ route('items.create') }}" class="mt-3 inline-block text-sm text-brand underline"> {{ __('interface.post_a_new_report') }} </a></div>
                @endforelse
            </div>
            <div class="mt-5">{{ $items->links() }}</div>
        </section>
        <aside class="grid gap-4">
            <section class="rounded-2xl border border-[#d5dfd1] bg-[#fffefa] p-5">
                <div class="mb-4 flex items-center justify-between"><h2 class="font-extrabold text-brand-ink"> {{ __('interface.recent_conversations') }} </h2><a href="{{ route('conversations.index') }}" class="text-xs text-brand underline"> {{ __('interface.all') }} </a></div>
                @forelse($conversations as $conversation)
                    <a href="{{ route('conversations.show', $conversation) }}" class="block border-t border-[#e6e9de] py-3"><strong class="text-sm text-brand-ink">{{ $conversation->otherUser(auth()->id())->name }}</strong><p class="mt-1 truncate text-xs text-brand-muted">{{ $conversation->latestMessage?->body ?? __('interface.open_conversation') }}</p></a>
                @empty
                    <p class="text-sm leading-7 text-brand-muted"> {{ __('interface.your_conversations_with_report_authors_will_appear_here') }} </p>
                @endforelse
            </section>
            <section class="rounded-2xl bg-brand p-5 text-white">
                <h2 class="font-extrabold text-[#efd8a8]"> {{ __('interface.make_your_report_clearer') }} </h2>
                <ul class="mt-3 space-y-3 text-sm leading-7 text-[#e1eee6]"><li> {{ __('interface.a_clear_photo_of_the_item_and_its') }} </li><li> {{ __('interface.region_and_date_of_loss_or_discovery') }} </li><li> {{ __('interface.update_the_report_status_after_the_item_is') }} </li></ul>
                <a href="{{ route('profile.edit') }}" class="mt-4 inline-block text-sm font-bold underline"> {{ __('interface.account_settings') }} </a>
            </section>
        </aside>
    </div>
</div>
@endsection