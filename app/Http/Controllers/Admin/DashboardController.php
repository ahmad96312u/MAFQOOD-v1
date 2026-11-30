<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function index()
    {
        $canViewItems = Gate::allows('items.view');
        $canViewReports = Gate::allows('reports.view');
        $stats = [
            'users' => Gate::allows('users.view') ? User::count() : 0,
            'items' => $canViewItems ? Item::count() : 0,
            'lost' => $canViewItems ? Item::where('type', 'lost')->count() : 0,
            'found' => $canViewItems ? Item::where('type', 'found')->count() : 0,
            'resolved' => $canViewItems ? Item::where('status', 'resolved')->count() : 0,
            'reports' => $canViewReports ? Report::count() : 0,
            'pending_reports' => $canViewReports ? Report::where('status', 'pending')->count() : 0,
        ];

        // إحصائيات الإعلانات آخر 6 أشهر
        $monthExpression = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";
        $monthlyItems = $canViewItems ? Item::select(
            DB::raw($monthExpression.' as month'),
            DB::raw('count(*) as total')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get() : collect();

        // توزيع الإعلانات على التصنيفات
        $categoryStats = $canViewItems && Gate::allows('categories.view') ? Category::withCount('items')
            ->orderByDesc('items_count')
            ->take(10)
            ->get() : collect();

        return view('admin.dashboard', compact('stats', 'monthlyItems', 'categoryStats'));
    }
}
