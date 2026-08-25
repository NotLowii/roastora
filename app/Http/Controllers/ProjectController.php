<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function show(Project $project): View
    {
        abort_unless(
            $project->status === 'published' &&
            $project->visibility === 'public',
            404
        );

        $project->load([
            'owner',
            'category',
            'tags',

            'reviewCategories' => function ($query) {
                $query
                    ->where('is_active', true)
                    ->orderBy('sort_order');
            },

            'versions.media',

            'versions.reviews' => function ($query) {
                $query
                    ->where('is_published', true)
                    ->where('status', 'published')
                    ->with([
                        'reviewer',
                        'scores.category',
                        'badges',

                        'comments' => function ($commentQuery) {
                            $commentQuery
                                ->whereNull('parent_id')
                                ->with([
                                    'user',
                                    'replies.user',
                                ])
                                ->latest();
                        },
                    ])
                    ->latest();
            },
        ]);

        $badges = Badge::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('projects.show', [
            'project' => $project,
            'badges' => $badges,
        ]);
    }
}