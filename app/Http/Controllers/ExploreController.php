<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));
        $category = $request->input('category');

        $query = Project::query()
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->with([
                'owner',
                'category',
                'tags',
                'versions.media',
                'versions.reviews' => function ($reviewQuery): void {
                    $reviewQuery
                        ->where('is_published', true)
                        ->where('status', 'published');
                },
            ])
            ->latest('published_at');

        if ($search !== '') {
            $query->where(function ($projectQuery) use ($search): void {
                $projectQuery
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('owner', function ($ownerQuery) use ($search): void {
                        $ownerQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })
                    ->orWhereHas('category', function ($categoryQuery) use ($search): void {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($category) {
            $query->whereHas('category', function ($categoryQuery) use ($category): void {
                $categoryQuery
                    ->where('slug', $category)
                    ->where('is_active', true);
            });
        }

        $projects = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('explore', [
            'projects' => $projects,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $category,
        ]);
    }
}