<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        $projects = $user->projects()
            ->with([
                'category',
                'versions',
            ])
            ->latest()
            ->take(10)
            ->get();

        $projectCount = $user->projects()->count();

        $reviewStats = DB::table('reviews')
            ->join(
                'project_versions',
                'reviews.project_version_id',
                '=',
                'project_versions.id'
            )
            ->join(
                'projects',
                'project_versions.project_id',
                '=',
                'projects.id'
            )
            ->where('projects.user_id', $user->id)
            ->selectRaw('COUNT(reviews.id) as total_reviews')
            ->selectRaw('COALESCE(AVG(reviews.overall_score), 0) as average_score')
            ->first();

        $totalReviews = (int) ($reviewStats->total_reviews ?? 0);

        $averageScore = round(
            (float) ($reviewStats->average_score ?? 0),
            1
        );

        $latestReviews = DB::table('reviews')
            ->join(
                'project_versions',
                'reviews.project_version_id',
                '=',
                'project_versions.id'
            )
            ->join(
                'projects',
                'project_versions.project_id',
                '=',
                'projects.id'
            )
            ->where('projects.user_id', $user->id)
            ->select(
                'reviews.id',
                'reviews.overall_score',
                'reviews.comment',
                'reviews.created_at',
                'projects.title as project_title'
            )
            ->latest('reviews.created_at')
            ->take(5)
            ->get();

        return view('dashboard', [
            'projects' => $projects,
            'projectCount' => $projectCount,
            'totalReviews' => $totalReviews,
            'averageScore' => $averageScore,
            'latestReviews' => $latestReviews,
        ]);
    }
}