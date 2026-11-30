<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportAction;
use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\Admin\AdminReportReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('reports.view');
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'reviewed', 'accepted', 'rejected'])],
            'reason' => ['nullable', Rule::in(['spam', 'fraud', 'wrong_category', 'offensive', 'duplicate', 'other'])],
        ]);
        $reports = Report::with(['user', 'reportable'])->latest()
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['reason'] ?? null, fn ($query, $reason) => $query->where('reason', $reason))
            ->paginate(20)->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        Gate::authorize('reports.view');
        $report->load(['user', 'reportable', 'adminReviewer']);

        return view('admin.reports.show', compact('report'));
    }

    public function update(Request $request, Report $report, AdminReportReview $review)
    {
        Gate::authorize('reports.update');
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'reviewed', 'accepted', 'rejected'])],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $review->review($report, $request->user('admin'), $data);

        return redirect()->route('admin.reports.index')->with('success', __('interface.report_updated'));
    }

    public function action(Request $request, Report $report, AdminReportReview $review)
    {
        Gate::authorize('reports.update');
        $data = $request->validate(['action' => ['required', Rule::enum(ReportAction::class)]]);
        $action = ReportAction::from($data['action']);
        if ($action->itemAbility() !== null) {
            Gate::authorize($action->itemAbility());
        }
        $review->review($report, $request->user('admin'), [], $action);

        return redirect()->route('admin.reports.index')->with('success', __('interface.action_completed'));
    }
}
