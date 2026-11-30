<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SiteReport
{
    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $to,
    ) {}

    private function duringPeriod(Builder $query): Builder
    {
        return $query->where('created_at', '>=', $this->from->startOfDay())
            ->where('created_at', '<', $this->to->addDay()->startOfDay());
    }

    public function items(): Builder
    {
        return $this->duringPeriod(Item::query());
    }

    public function summary(): array
    {
        $items = $this->items()->selectRaw("COUNT(*) AS total,
            SUM(CASE WHEN type = 'lost' THEN 1 ELSE 0 END) AS lost,
            SUM(CASE WHEN type = 'found' THEN 1 ELSE 0 END) AS found,
            SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) AS resolved,
            SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active,
            SUM(CASE WHEN status = 'hidden' THEN 1 ELSE 0 END) AS hidden,
            SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) AS closed,
            COALESCE(SUM(views_count), 0) AS views")->first();

        $reports = $this->duringPeriod(Report::query())->selectRaw("COUNT(*) AS total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN status = 'reviewed' THEN 1 ELSE 0 END) AS reviewed,
            SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) AS accepted,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected")->first();

        return [
            'users' => $this->duringPeriod(User::query())->count(),
            'items' => (int) $items->total,
            'lost' => (int) $items->lost,
            'found' => (int) $items->found,
            'resolved' => (int) $items->resolved,
            'active' => (int) $items->active,
            'hidden' => (int) $items->hidden,
            'closed' => (int) $items->closed,
            'views' => (int) $items->views,
            'reports' => (int) $reports->total,
            'pending_reports' => (int) $reports->pending,
            'reviewed_reports' => (int) $reports->reviewed,
            'accepted_reports' => (int) $reports->accepted,
            'rejected_reports' => (int) $reports->rejected,
        ];
    }

    public function categories(): Collection
    {
        return Category::query()->withCount([
            'items' => fn (Builder $query) => $this->duringPeriod($query),
            'items as resolved_count' => fn (Builder $query) => $this->duringPeriod($query)->where('status', 'resolved'),
        ])->orderByDesc('items_count')->get();
    }

    public function sheets(array $summary, Collection $categories): iterable
    {
        yield __('interface.general_summary') => $this->summaryRows($summary);
        yield __('interface.categories') => (function () use ($categories) {
            yield [__('interface.category'), __('interface.items_posted_during_this_period'), __('interface.currently_returned')];
            foreach ($categories as $category) {
                yield [$category->name_ar, $category->items_count, $category->resolved_count];
            }
        })();
        yield __('interface.items') => (function () {
            yield [__('interface.item_id'), __('interface.title_baffa4'), __('interface.category'), __('interface.region'), __('interface.type'), __('interface.current_status'), __('interface.total_views'), __('interface.posted_on')];
            foreach ($this->items()->with(['category', 'region'])->lazyById(500) as $item) {
                yield [
                    $item->id, $item->title, $item->category?->name_ar ?? __('interface.uncategorized'),
                    $item->region?->name_ar ?? __('interface.not_specified'), $item->type === 'lost' ? __('interface.lost') : __('interface.found'),
                    ['active' => __('interface.active'), 'resolved' => __('interface.returned_3e8da6'), 'hidden' => __('interface.hidden'), 'closed' => __('interface.closed')][$item->status] ?? $item->status,
                    $item->views_count, $item->created_at->format('Y-m-d H:i'),
                ];
            }
        })();
    }

    private function summaryRows(array $summary): iterable
    {
        yield [__('interface.metric'), __('interface.value')];
        yield [__('interface.period_start'), $this->from->toDateString()];
        yield [__('interface.period_end_inclusive'), $this->to->toDateString()];
        yield [__('interface.report_generated_at'), now()->format('Y-m-d H:i')];
        foreach ([
            'users' => __('interface.users_registered_during_this_period'), 'items' => __('interface.items_posted_during_this_period'),
            'lost' => __('interface.lost_items'), 'found' => __('interface.found_items'), 'resolved' => __('interface.currently_returned'),
            'active' => __('interface.currently_active_items'), 'hidden' => __('interface.currently_hidden_items'), 'closed' => __('interface.currently_closed_items'),
            'views' => __('interface.total_views_of_items_from_this_period'), 'reports' => __('interface.reports_received_during_this_period'),
            'pending_reports' => __('interface.currently_pending_reports'), 'reviewed_reports' => __('interface.currently_reviewed_reports'),
            'accepted_reports' => __('interface.currently_accepted_reports'), 'rejected_reports' => __('interface.currently_rejected_reports'),
        ] as $key => $label) {
            yield [$label, $summary[$key]];
        }
        yield [__('interface.report_scope'), __('interface.the_period_is_based_on_creation_dates_statuses')];
    }
}
