@extends('layouts.admin')
@section('title', __('interface.overview'))
@section('description', __('interface.an_overview_of_platform_activity_todays_priorities_and'))
@section('content')
@php
    $resolvedPercent = $stats['items'] > 0 ? min(100, round($stats['resolved'] / $stats['items'] * 100)) : 0;
    $overviewCards = [
        ['users', __('interface.users'), 'fa-users', 'admin.users.index', __('interface.luqya_community_accounts')],
        ['items', __('interface.total_items'), 'fa-box-open', 'admin.items.index', __('interface.lost_and_found_items_on_the_platform')],
        ['resolved', __('interface.returned'), 'fa-hand-holding-heart', 'admin.items.index', __('interface.belongings_returned_to_their_owners')],
        ['reports', __('interface.total_reports'), 'fa-shield-halved', 'admin.reports.index', __('interface.review_and_protect_the_community')],
    ];
@endphp
@can('reports.view')
<section class="admin-overview-banner" aria-labelledby="review-heading">
    <div>
        <h2 id="review-heading">{{ $stats['pending_reports'] > 0 ? __('interface.reports_need_your_attention') : __('interface.the_review_list_is_up_to_date') }}</h2>
        <p>@if($stats['pending_reports'] > 0) {{ __('interface.pending_reports_help', ['count' => number_format($stats['pending_reports'])]) }} @else {{ __('interface.no_pending_help') }} @endif</p>
    </div>
    <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="admin-button"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> {{ __('interface.review_reports') }} <span aria-hidden="true">←</span></a>
</section>
@endcan
@if(!auth('admin')->user()->super_admin && empty(auth('admin')->user()->allowedAbilities()))
    <p class="admin-alert" role="status"> {{ __('interface.no_section_permissions_are_assigned_to_your_account') }} </p>
@endif
<section class="admin-stats-grid" aria-label="{{ __('interface.platform_statistics') }}">
    @foreach($overviewCards as [$key, $label, $icon, $route, $hint])
        @can(($key === 'resolved' ? 'items' : $key).'.view')
        <a href="{{ route($route, $key === 'resolved' ? ['status' => 'resolved'] : []) }}" class="admin-stat">
            <div class="admin-stat-top"><span>{{ $label }}</span><span class="admin-stat-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span></div>
            <strong class="admin-stat-value">{{ number_format($stats[$key]) }}</strong>
            <span class="admin-stat-foot"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> {{ $hint }}</span>
        </a>
        @endcan
    @endforeach
</section>
<div class="admin-analysis-grid">
    @can('items.view')
    <section class="admin-panel" aria-labelledby="monthly-heading">
        <div class="admin-section-heading"><div><h2 id="monthly-heading"> {{ __('interface.item_activity') }} </h2><p> {{ __('interface.items_posted_in_the_last_6_months') }} </p></div><span class="admin-result-count">{{ __('interface.items_count', ['count' => number_format($monthlyItems->sum('total'))]) }}</span></div>
        @if($monthlyItems->sum('total') > 0)
            <div class="admin-chart-summary"><span><i class="admin-chart-dot" aria-hidden="true"></i> {{ __('interface.items_posted') }} </span></div>
            <div class="admin-chart-wrap"><canvas id="monthlyChart" role="img" aria-label="{{ __('interface.item_activity_over_the_last_six_months_data') }}"></canvas></div>
            <details class="admin-data-summary"><summary> {{ __('interface.view_item_data') }} </summary><dl>@foreach($monthlyItems as $month)<dt>{{ $month->month }}</dt><dd>{{ __('interface.items_count', ['count' => number_format($month->total)]) }}</dd>@endforeach</dl></details>
        @else
            <div class="admin-chart-fallback"><i class="fa-solid fa-chart-line" aria-hidden="true"></i><p> {{ __('interface.no_items_were_posted_during_this_period') }} </p><a href="{{ route('admin.items.index') }}" class="admin-button admin-button-secondary"> {{ __('interface.browse_items') }} </a></div>
        @endif
    </section>
    @can('categories.view')
    <section class="admin-panel" aria-labelledby="category-heading">
        <div class="admin-section-heading"><div><h2 id="category-heading"> {{ __('interface.items_by_category') }} </h2><p> {{ __('interface.most_used_categories_up_to_10_categories') }} </p></div></div>
        @if($categoryStats->sum('items_count') > 0)
            <div class="admin-chart-wrap"><canvas id="categoryChart" role="img" aria-label="{{ __('interface.comparison_of_item_counts_by_category_data_is') }}"></canvas></div>
            <details class="admin-data-summary"><summary> {{ __('interface.view_category_data') }} </summary><dl>@foreach($categoryStats as $category)<dt>{{ $category->getTranslation('name') }}</dt><dd>{{ __('interface.items_count', ['count' => number_format($category->items_count)]) }}</dd>@endforeach</dl></details>
        @else
            <div class="admin-chart-fallback"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><p> {{ __('interface.the_comparison_will_appear_when_items_are_added') }} </p><a href="{{ route('admin.categories.index') }}" class="admin-button admin-button-secondary"> {{ __('interface.manage_categories') }} </a></div>
        @endif
    </section>
    @endcan
    @endcan
</div>
<div class="admin-lower-grid">
    @can('items.view')
    <section class="admin-panel" aria-labelledby="impact-heading">
        <div class="admin-section-heading"><div><h2 id="impact-heading"> {{ __('interface.behind_every_number_is_a_belonging') }} </h2><p> {{ __('interface.item_distribution_and_the_platforms_impact_on_returning') }} </p></div><i class="fa-solid fa-hand-holding-heart" aria-hidden="true" style="color:var(--admin-green);font-size:24px"></i></div>
        <div class="admin-distribution"><div><span> {{ __('interface.lost_item_reports') }} </span><strong>{{ number_format($stats['lost']) }}</strong></div><div><span> {{ __('interface.found_item_reports') }} </span><strong>{{ number_format($stats['found']) }}</strong></div><div><span> {{ __('interface.returned') }} </span><strong>{{ number_format($stats['resolved']) }}</strong></div></div>
        <div class="admin-progress-track" role="progressbar" aria-label="{{ __('interface.returned_items_as_a_percentage_of_all_items') }}" aria-valuenow="{{ $resolvedPercent }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ $resolvedPercent }}%"></span></div>
        <div class="admin-progress-caption"><span> {{ __('interface.returned_items_as_a_share_of_the_total') }} </span><strong>{{ $resolvedPercent }}%</strong></div>
    </section>
    @endcan
    <section class="admin-panel" aria-labelledby="quick-heading">
        <div class="admin-section-heading"><div><h2 id="quick-heading"> {{ __('interface.quick_access') }} </h2><p> {{ __('interface.tools_for_managing_your_day') }} </p></div></div>
        <div class="admin-quick-links">
            @foreach([['admin.site-reports.index', 'fa-file-excel', __('interface.site_reports'), __('interface.period_statistics_and_excel_export')], ['admin.items.index', 'fa-box-open', __('interface.manage_items'), __('interface.review_content_and_update_its_status')], ['admin.users.index', 'fa-user-shield', __('interface.users_and_permissions'), __('interface.manage_accounts_and_roles')], ['admin.categories.create', 'fa-plus', __('interface.add_category'), __('interface.organize_items_to_make_them_easier_to_find')]] as [$route, $icon, $label, $hint])
                @can(['admin.site-reports.index' => 'sitereports.view', 'admin.items.index' => 'items.view', 'admin.users.index' => 'users.view', 'admin.categories.create' => 'categories.create'][$route])
                <a href="{{ route($route) }}"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i><span><strong>{{ $label }}</strong><small>{{ $hint }}</small></span><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>
                @endcan
            @endforeach
        </div>
    </section>
</div>
<script type="application/json" data-admin-charts>{"months":@json($monthlyItems->pluck('month')),"monthlyTotals":@json($monthlyItems->pluck('total')),"categories":@json($categoryStats->pluck('name')),"categoryTotals":@json($categoryStats->pluck('items_count'))}</script>
@endsection
