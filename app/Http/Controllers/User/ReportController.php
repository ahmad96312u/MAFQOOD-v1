<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ReportRequest;
use App\Models\Item;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function create(Item $item)
    {
        $this->authorize('view', $item);

        return view('user.reports.create', compact('item'));
    }

    public function store(ReportRequest $request, Item $item)
    {
        $data = $request->validated();
        $report = Report::firstOrCreate([
            'user_id' => Auth::id(),
            'reportable_type' => Item::class,
            'reportable_id' => $item->id,
        ], [
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
            'status' => 'pending',
        ]);

        if (! $report->wasRecentlyCreated) {
            return back()->with('error', __('messages.report_already_sent'));
        }

        return redirect()->route('items.show', $item)
            ->with('success', __('messages.report_submitted'));
    }
}
