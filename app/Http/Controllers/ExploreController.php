<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->with([
                'owner',
                'category',
                'tags',
                'versions.media',
                'versions.reviews',
            ])
            ->latest('published_at')
            ->paginate(12);

        return view('explore', [
            'projects' => $projects,
        ]);
    }
}