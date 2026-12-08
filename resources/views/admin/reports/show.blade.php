@extends('layouts.admin')

@section('title', __('interface.report_details'))

@section('description', __('interface.review_the_report_and_item_details_before_updating'))

@section('content')

<div class="max-w-3xl">
    <a href="{{ route('admin.reports.index') }}" class="text-sm text-gray-500 hover:text-primary-600 mb-4 inline-block">
        <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i> {{ __('interface.back_to_reports') }} </a>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">

        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold">{{ __('interface.report_number', ['number' => $report->id]) }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $report->created_at->format('Y-m-d H:i') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-semibold
                {{ $report->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                {{ $report->status === 'accepted' ? 'bg-green-100 text-green-700' : '' }}
                {{ $report->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                {{ $report->status === 'reviewed' ? 'bg-blue-100 text-blue-700' : '' }}">
                {{ ['pending' => __('interface.pending_review'), 'reviewed' => __('interface.reviewed'), 'accepted' => __('interface.accepted'), 'rejected' => __('interface.rejected')][$report->status] ?? $report->status }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-xs text-gray-500 mb-1"> {{ __('interface.reporter') }} </div>
                <div class="font-medium">{{ $report->user?->name ?? '—' }}</div>
                <div class="text-xs text-gray-500">{{ $report->user?->email ?? '' }}</div>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-xs text-gray-500 mb-1"> {{ __('interface.reason') }} </div>
                <div class="font-medium">{{ $report->reason_label }}</div>
            </div>
        </div>

        @if($report->details)
            <div>
                <div class="text-xs text-gray-500 mb-1"> {{ __('interface.details') }} </div>
                <p class="bg-yellow-50 rounded-lg p-3 text-sm">{{ $report->details }}</p>
            </div>
        @endif

        @if($report->reportable_type === \App\Models\Item::class && $report->reportable)
            <div class="border-t border-gray-100 pt-4">
                <h3 class="font-bold mb-2"> {{ __('interface.reported_item') }} </h3>
                <div class="bg-gray-50 rounded-lg p-4 flex items-center gap-3">
                    <img src="{{ $report->reportable->first_image_url }}" class="w-16 h-16 rounded-lg object-cover" alt="">
                    <div class="flex-1">
                        <a href="{{ route('items.show', $report->reportable) }}" target="_blank" class="font-medium hover:text-primary-600">
                            {{ $report->reportable->title }}
                        </a>
                        <div class="text-xs text-gray-500">{{ $report->reportable->user->name }}</div>
                    </div>
                </div>
            </div>
        @endif

        @if($errors->any())<div class="admin-alert admin-alert-error" role="alert" tabindex="-1" data-admin-errors><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        {{-- Update status --}}
        @if(! $report->isReviewed())
        @can('reports.update')
<form method="POST" action="{{ route('admin.reports.update', $report) }}" class="border-t border-gray-100 pt-4 space-y-3">
            @csrf @method('PUT')

            <div>
                <label for="admin-status" class="block text-sm font-medium text-gray-700 mb-1"> {{ __('interface.update_status') }} </label>
            <select id="admin-status" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2.5" @if($errors->has('status')) aria-invalid="true" aria-describedby="admin-status-error" @endif>
                    <option value="" disabled selected>{{ __('interface.pending_review') }}</option>
                    <option value="reviewed" {{ $report->status === 'reviewed' ? 'selected' : '' }}> {{ __('interface.reviewed') }} </option>
                    <option value="accepted" {{ $report->status === 'accepted' ? 'selected' : '' }}> {{ __('interface.accepted') }} </option>
                    <option value="rejected" {{ $report->status === 'rejected' ? 'selected' : '' }}> {{ __('interface.rejected') }} </option>
                </select>
            @error('status')<p id="admin-status-error" class="admin-field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="admin-admin_note" class="block text-sm font-medium text-gray-700 mb-1"> {{ __('interface.note_optional') }} </label>
            <textarea id="admin-admin_note" name="admin_note" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2.5" @if($errors->has('admin_note')) aria-invalid="true" aria-describedby="admin-admin_note-error" @endif>{{ old('admin_note', $report->admin_note) }}</textarea>
            @error('admin_note')<p id="admin-admin_note-error" class="admin-field-error">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                <i class="fa-solid fa-check ml-2" aria-hidden="true"></i> {{ __('interface.save_update') }} </button>
        </form>
@endcan
        @else
            <div class="border-t border-gray-100 pt-4 space-y-3">
                <p class="text-sm text-gray-600">{{ __('interface.this_report_has_already_been_processed') }}</p>
                @if(filled($report->admin_note))
                    <div><h3 class="font-semibold">{{ __('complaints.admin_reply') }}</h3><p class="mt-1 whitespace-pre-wrap break-words">{{ $report->admin_note }}</p></div>
                @endif
            </div>
        @endif

        @if(! $report->isReviewed() && auth('admin')->user()->can('reports.update'))
            <div class="border-t border-gray-100 pt-4">
                <h3 class="font-bold mb-3"> {{ __('interface.quick_actions') }} </h3>
                <div class="flex gap-2 flex-wrap"><x-admin.report-actions :report="$report" /></div>
            </div>
        @endif
    </div>
</div>
@endsection
