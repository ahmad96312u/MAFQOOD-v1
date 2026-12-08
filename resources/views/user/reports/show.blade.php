@extends('layouts.app')

@section('title', __('interface.report_inappropriate_content'))

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <article class="site-surface rounded-xl p-6 space-y-6">
        <header>
            <a href="{{ route('items.show', $item) }}" class="text-sm text-brand underline">{{ __('interface.back_to_report_655b6d') }}</a>
            <h1 class="text-2xl font-bold mt-3">{{ __('interface.report_inappropriate_content') }}</h1>
            <p class="mt-2 text-sm text-gray-600">{{ __('complaints.read_only') }}</p>
        </header>
        <dl class="space-y-4">
            <div><dt class="font-semibold">{{ __('complaints.item') }}</dt><dd class="mt-1 break-words">{{ $item->title }}</dd></div>
            <div><dt class="font-semibold">{{ __('complaints.status') }}</dt><dd class="mt-1">{{ __('complaints.statuses.'.$report->status) }}</dd></div>
            <div><dt class="font-semibold">{{ __('interface.report_reason_c99847') }}</dt><dd class="mt-1">{{ $report->reason_label }}</dd></div>
            @if(filled($report->details))
                <div><dt class="font-semibold">{{ __('complaints.details') }}</dt><dd class="mt-1 whitespace-pre-wrap break-words">{{ $report->details }}</dd></div>
            @endif
            @if(filled($report->admin_note))
                <div class="border-t pt-4"><dt class="font-semibold">{{ __('complaints.admin_reply') }}</dt><dd class="mt-1 whitespace-pre-wrap break-words">{{ $report->admin_note }}</dd></div>
            @endif
        </dl>
    </article>
</div>
@endsection
