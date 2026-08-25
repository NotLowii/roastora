<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Review;
use Illuminate\View\View;

class WelcomeController extends Controller
{
    public function index(): View
    {
        $publishedProjectsQuery = Project::query()
            ->where('status', 'published')
            ->where('visibility', 'public');

        $projects = (clone $publishedProjectsQuery)
            ->with([
                'owner',
                'category',
                'tags',
                'versions' => function ($query): void {
                    $query
                        ->with([
                            'media',
                            'reviews' => function ($reviewQuery): void {
                                $reviewQuery
                                    ->where('is_published', true)
                                    ->where('status', 'published');
                            },
                        ])
                        ->orderByDesc('is_current')
                        ->latest();
                },
            ])
            ->latest('published_at')
            ->take(8)
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $totalProjects = (clone $publishedProjectsQuery)->count();

        $totalReviews = Review::query()
            ->where('is_published', true)
            ->where('status', 'published')
            ->count();

        $communityAverage = Review::query()
            ->where('is_published', true)
            ->where('status', 'published')
            ->whereNotNull('overall_score')
            ->avg('overall_score');

        $communityAverage = $communityAverage !== null
            ? number_format((float) $communityAverage, 1)
            : '—';

        $heroProject = $projects->first();

        return view('welcome', [
            'projects' => $projects,
            'categories' => $categories,
            'heroProject' => $heroProject,
            'totalProjects' => $totalProjects,
            'totalReviews' => $totalReviews,
            'communityAverage' => $communityAverage,
        ]);
    }
}