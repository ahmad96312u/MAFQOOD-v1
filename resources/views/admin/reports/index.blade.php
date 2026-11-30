@extends('layouts.admin')

@section('title', __('interface.reports'))

@section('description', __('interface.review_reports_and_their_details_before_taking_action'))

@section('content')
<x-flash-message/>
<div class="admin-resource-intro"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><div><strong> {{ __('interface.a_safe_community_starts_with_review') }} </strong><p> {{ __('interface.review_reports_and_their_details_before_taking_action') }} </p></div></div>

<div class="admin-filter-panel bg-white rounded-xl shadow-sm p-4 mb-4">
    <div class="admin-section-heading"><div><h2> {{ __('interface.search_and_filter') }} </h2><p> {{ __('interface.filter_reports_by_status_and_reason_to_find') }} </p></div></div>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="admin-filter-field">
            <label for="filter-status"> {{ __('interface.report_status') }} </label>
            <select id="filter-status" name="status" class="border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
            <option value=""> {{ __('interface.all_statuses') }} </option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}> {{ __('interface.pending_review') }} </option>
            <option value="reviewed" {{ request('status') === 'reviewed' ? 'selected' : '' }}> {{ __('interface.reviewed') }} </option>
            <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}> {{ __('interface.accepted') }} </option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}> {{ __('interface.rejected') }} </option>
        </select>
        </div>

        <div class="admin-filter-field">
            <label for="filter-reason"> {{ __('interface.report_reason') }} </label>
            <select id="filter-reason" name="reason" class="border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
            <option value=""> {{ __('interface.all_reasons') }} </option>
            <option value="spam" {{ request('reason') === 'spam' ? 'selected' : '' }}> {{ __('interface.spam') }} </option>
            <option value="fraud" {{ request('reason') === 'fraud' ? 'selected' : '' }}> {{ __('interface.fraud') }} </option>
            <option value="wrong_category" {{ request('reason') === 'wrong_category' ? 'selected' : '' }}> {{ __('interface.wrong_category') }} </option>
            <option value="offensive" {{ request('reason') === 'offensive' ? 'selected' : '' }}> {{ __('interface.offensive_content') }} </option>
            <option value="duplicate" {{ request('reason') === 'duplicate' ? 'selected' : '' }}> {{ __('interface.duplicate') }} </option>
            <option value="other" {{ request('reason') === 'other' ? 'selected' : '' }}> {{ __('interface.latest') }} </option>
        </select>
        </div>

        <div class="admin-filter-actions">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-semibold text-sm transition">
            <i class="fa-solid fa-filter ml-1" aria-hidden="true"></i> {{ __('interface.apply') }} </button>
        <a href="{{ route('admin.reports.index') }}" class="admin-button admin-button-secondary"> {{ __('interface.clear_filters') }} </a>
        </div>
    </form>
</div>

<div class="admin-table-scroll bg-white rounded-xl shadow-sm overflow-hidden" role="region" aria-label="{{ __('interface.reports_table') }}" tabindex="0">
    <table class="w-full text-sm">
        <caption class="admin-table-caption"> {{ __('interface.reports') }} <small>{{ __('interface.results_count', ['count' => number_format($reports->total())]) }}</small></caption>
        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
            <tr>
                <th scope="col" class="text-right py-3 px-4">#</th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.amount') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.item') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.reason') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.status') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.date') }} </th>
                <th scope="col" class="text-right py-3 px-4"> {{ __('interface.actions') }} </th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3 px-4 text-xs">#{{ $report->id }}</td>
                    <td class="py-3 px-4 text-xs">{{ $report->user?->name ?? '—' }}</td>
                    <td class="py-3 px-4">
                        @if($report->reportable_type === \App\Models\Item::class && $report->reportable)
                            <a href="{{ route('items.show', $report->reportable) }}" target="_blank" class="text-primary-600 hover:underline text-xs line-clamp-1">
                                {{ $report->reportable->title }}
                            </a>
                        @else
                            <span class="text-gray-400 text-xs">—</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-xs">{{ $report->reason_label }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $report->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $report->status === 'accepted' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $report->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $report->status === 'reviewed' ? 'bg-blue-100 text-blue-700' : '' }}">
                            {{ ['pending' => __('interface.pending_review'), 'reviewed' => __('interface.reviewed'), 'accepted' => __('interface.accepted'), 'rejected' => __('interface.rejected')][$report->status] ?? $report->status }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-xs text-gray-500">{{ $report->created_at->format('Y-m-d') }}</td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.reports.show', $report) }}" class="text-primary-600" aria-label="{{ __('interface.review_report_details') }}" title="{{ __('interface.review_details') }}"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                            <x-admin.report-actions :report="$report" compact />
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-10 text-gray-400"> {{ __('interface.no_matching_reports_adjust_the_filters_to_see') }} </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="flex justify-center mt-4">
    {{ $reports->links() }}
</div>

@endsection
