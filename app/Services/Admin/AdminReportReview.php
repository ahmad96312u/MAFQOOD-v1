<?php

namespace App\Services\Admin;

use App\Enums\ReportAction;
use App\Models\Admin;
use App\Models\Item;
use App\Models\Report;
use App\Notifications\ReportStatusChanged;
use Illuminate\Support\Facades\DB;

class AdminReportReview
{
    public function review(Report $report, Admin $admin, array $data, ?ReportAction $action = null): void
    {
        DB::transaction(function () use ($report, $admin, $data, $action) {
            $report = Report::whereKey($report->id)->lockForUpdate()->firstOrFail();
            if ($action !== null) {
                abort_unless($report->status === 'pending', 422, __('interface.this_report_has_already_been_processed'));
                if ($action->itemAbility() !== null) {
                    $item = $report->reportable;
                    abort_unless($item instanceof Item, 422, __('interface.the_item_does_not_exist'));
                    match ($action) {
                        ReportAction::HideItem => $item->update(['status' => 'hidden']),
                        ReportAction::DeleteItem => $item->delete(),
                        default => null,
                    };
                }
                $data['status'] = $action === ReportAction::Dismiss ? 'rejected' : 'accepted';
            }
            $report->update(array_merge($data, [
                'reviewed_by' => null, 'reviewed_by_admin_id' => $admin->id, 'reviewed_at' => now(),
            ]));
        });
        $report->refresh();
        $report->user?->notify(new ReportStatusChanged($report, $report->status));
    }
}
