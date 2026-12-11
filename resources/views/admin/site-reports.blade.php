@extends('layouts.admin')
@section('title', __('interface.site_reports'))
@section('description', __('interface.review_platform_activity_for_a_chosen_period_and'))

@section('content')
    <section class="admin-report-toolbar admin-panel">


        <div class="admin-section-heading">
            <div>
                <h2> {{ __('interface.choose_report_period') }} </h2>
                <p>{{ __('interface.period_dates', ['from' => $from, 'to' => $to]) }}</p>
            </div>
            @canAbility('sitereports.export')
            <a href="{{ route('admin.site-reports.export', ['from' => $from, 'to' => $to]) }}"
                class="admin-button admin-button-primary">
                <i class="fa-solid fa-file-excel" aria-hidden="true"></i> {{ __('interface.export_excel') }} </a>
            @endcanAbility
        </div>
        @if ($errors->any())
            <div class="admin-alert admin-alert-error" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="GET" action="{{ route('admin.site-reports.index') }}" class="admin-report-filters">
            <div class="admin-filter-field"><label for="report-from"> {{ __('interface.from_date') }} </label><input id="report-from" type="date"
                    name="from" value="{{ old('from', $from) }}" required></div>
            <div class="admin-filter-field"><label for="report-to"> {{ __('interface.to_date') }} </label><input id="report-to" type="date"
                    name="to" value="{{ old('to', $to) }}" required></div>
            <button type="submit" class="admin-button admin-button-primary"><i class="fa-solid fa-filter"
                    aria-hidden="true"></i> {{ __('interface.view_report_abca2f') }} </button>
            <a href="{{ route('admin.site-reports.index') }}" class="admin-button admin-button-secondary"> {{ __('interface.last_30_days') }} </a>
        </form>
    </section>

    <div class="admin-report-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i>
        <p> {{ __('interface.the_period_is_based_on_when_an_account') }} </p>
    </div>

    <section class="admin-stats-grid" aria-label="{{ __('interface.period_summary') }}">
        @foreach ([['users', __('interface.new_users'), 'fa-users', __('interface.accounts_registered_during_this_period')], ['items', __('interface.published_items'), 'fa-box-open', __('interface.items_added_during_this_period')], ['resolved', __('interface.currently_returned_ac3663'), 'fa-hand-holding-heart', __('interface.of_items_created_in_the_selected_period')], ['reports', __('interface.incoming_reports'), 'fa-shield-halved', __('interface.reports_submitted_during_this_period')]] as [$key, $label, $icon, $hint])
            <div class="admin-stat">
                <div class="admin-stat-top"><span>{{ $label }}</span><span class="admin-stat-icon"><i
                            class="fa-solid {{ $icon }}" aria-hidden="true"></i></span></div><strong
                    class="admin-stat-value">{{ number_format($summary[$key]) }}</strong><span
                    class="admin-stat-foot">{{ $hint }}</span>
            </div>
        @endforeach
    </section>

    <div class="admin-analysis-grid">
        <section class="admin-panel">
            <div class="admin-section-heading">
                <div>
                    <h2> {{ __('interface.item_statuses_for_this_period') }} </h2>
                    <p>{{ __('interface.item_type_counts', ['lost' => number_format($summary['lost']), 'found' => number_format($summary['found'])]) }}</p>
                </div><span class="admin-result-count">{{ __('interface.views_count', ['count' => number_format($summary['views'])]) }}</span>
            </div>
            <dl class="admin-report-breakdown">
                @foreach (['active' => __('interface.active_6cf44b'), 'resolved' => __('interface.returned'), 'hidden' => __('interface.hidden_9b3d8d'), 'closed' => __('interface.closed_249b0f')] as $key => $label)
                    <div>
                        <dt>{{ $label }}</dt>
                        <dd>{{ number_format($summary[$key]) }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
        <section class="admin-panel">
            <div class="admin-section-heading">
                <div>
                    <h2> {{ __('interface.follow_reports_for_this_period') }} </h2>
                    <p> {{ __('interface.current_status_of_reports_received_during_this_period') }} </p>
                </div>
            </div>
            <dl class="admin-report-breakdown">
                @foreach (['pending_reports' => __('interface.pending_review'), 'reviewed_reports' => __('interface.reviewed'), 'accepted_reports' => __('interface.accepted_3eccce'), 'rejected_reports' => __('interface.rejected_73bbc1')] as $key => $label)
                    <div>
                        <dt>{{ $label }}</dt>
                        <dd>{{ number_format($summary[$key]) }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>

    <section class="admin-panel admin-report-categories">
        <div class="admin-section-heading">
            <div>
                <h2> {{ __('interface.category_performance') }} </h2>
                <p> {{ __('interface.items_created_in_this_period_and_currently_returned') }} </p>
            </div>
        </div>
        <div class="admin-table-scroll" role="region" aria-label="{{ __('interface.category_performance') }}" tabindex="0">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th scope="col"> {{ __('interface.category') }} </th>
                        <th scope="col"> {{ __('interface.items') }} </th>
                        <th scope="col"> {{ __('interface.currently_returned') }} </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr class="border-b border-gray-100">
                            <td>{{ $category->getTranslation('name') }}</td>
                            <td>{{ number_format($category->items_count) }}</td>
                            <td>{{ number_format($category->resolved_count) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3"> {{ __('interface.no_categories_to_display') }} </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-section-heading">
            <div>
                <h2> {{ __('interface.items_in_this_period') }} </h2>
                <p> {{ __('interface.the_website_shows_20_items_per_page_excel') }} </p>
            </div><span class="admin-result-count">{{ __('interface.items_count', ['count' => number_format($items->total())]) }}</span>
        </div>
        <div class="admin-table-scroll" role="region" aria-label="{{ __('interface.items_in_this_period') }}" tabindex="0">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th scope="col"> {{ __('interface.item') }} </th>
                        <th scope="col"> {{ __('interface.category') }} </th>
                        <th scope="col"> {{ __('interface.type') }} </th>
                        <th scope="col"> {{ __('interface.current_status') }} </th>
                        <th scope="col"> {{ __('interface.posted_on') }} </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr class="border-b border-gray-100">
                            <td><a class="text-primary-600"
                                    href="{{ route('admin.items.show', $item) }}">{{ $item->title }}</a></td>
                            <td>{{ $item->category?->getTranslation('name') ?? __('interface.uncategorized') }}</td>
                            <td>{{ $item->type === 'lost' ? __('interface.lost') : __('interface.found') }}</td>
                            <td>{{ $item->status_label }}</td>
                            <td><time
                                    datetime="{{ $item->created_at->toDateString() }}">{{ $item->created_at->format('Y-m-d') }}</time>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"> {{ __('interface.no_items_match_the_selected_period_try_a') }} </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $items->links() }}</div>
    </section>
@endsection
