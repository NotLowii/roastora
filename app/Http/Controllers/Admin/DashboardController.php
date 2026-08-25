<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),

            'totalProjects' => Project::count(),

            'totalReviews' => Review::count(),

            'reviewsToday' => Review::query()
                ->whereDate('created_at', today())
                ->count(),

            'openReports' => DB::table('reports')
                ->whereIn('status', ['pending', 'reviewing'])
                ->count(),

            'recentUsers' => User::query()
                ->latest()
                ->take(7)
                ->get(),

            'recentProjects' => Project::query()
                ->with('owner')
                ->latest()
                ->take(7)
                ->get(),

            'recentReports' => DB::table('reports')
                ->leftJoin('users', 'reports.reporter_id', '=', 'users.id')
                ->select(
                    'reports.*',
                    'users.name as reporter_name'
                )
                ->latest('reports.created_at')
                ->take(7)
                ->get(),
        ]);
    }
}