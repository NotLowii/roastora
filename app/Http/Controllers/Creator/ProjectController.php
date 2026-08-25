<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Creator\StoreProjectRequest;
use App\Models\Category;
use App\Models\Project;
use App\Models\ReviewCategory;
use App\Models\Tag;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = request()->user()
            ->projects()
            ->with([
                'category',
                'tags',
                'versions.media',
                'versions.reviews',
            ])
            ->latest()
            ->paginate(12);

        return view('creator.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function create(): View
    {
        return view('creator.projects.create', [
            'categories' => Category::query()
                ->orderBy('name')
                ->get(),

            'tags' => Tag::query()
                ->orderBy('name')
                ->get(),

            'reviewCategories' => ReviewCategory::query()
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(
        StoreProjectRequest $request,
        ProjectService $projects
    ): RedirectResponse {
        $project = $projects->create(
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('creator.projects.show', $project)
            ->with(
                'success',
                'Project created successfully. Version 1 is ready for community feedback.'
            );
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);

        $project->load([
            'owner',
            'category',
            'tags',
            'reviewCategories',
            'versions.media',
            'versions.reviews.reviewer',
        ]);

        return view('creator.projects.show', [
            'project' => $project,
        ]);
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        return view('creator.projects.edit', [
            'project' => $project,

            'categories' => Category::query()
                ->orderBy('name')
                ->get(),

            'tags' => Tag::query()
                ->orderBy('name')
                ->get(),

            'reviewCategories' => ReviewCategory::query()
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(
        Request $request,
        Project $project
    ): RedirectResponse {
        $this->authorize('update', $project);

        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:20000',
            ],

            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],

            'feedback_request' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'visibility' => [
                'required',
                'in:public,private',
            ],

            'tag_ids' => [
                'nullable',
                'array',
            ],

            'tag_ids.*' => [
                'integer',
                'distinct',
                'exists:tags,id',
            ],

            'review_category_ids' => [
                'nullable',
                'array',
            ],

            'review_category_ids.*' => [
                'integer',
                'distinct',
                'exists:review_categories,id',
            ],
        ]);

        $project->update([
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'],
            'feedback_request' => $data['feedback_request'] ?? null,
            'visibility' => $data['visibility'],
        ]);

        $project->tags()->sync(
            $data['tag_ids'] ?? []
        );

        $project->reviewCategories()->sync(
            $data['review_category_ids'] ?? []
        );

        return redirect()
            ->route('creator.projects.show', $project)
            ->with(
                'success',
                'Project updated successfully.'
            );
    }

    public function publish(Project $project): RedirectResponse
    {
        $this->authorize('publish', $project);

        $project->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with(
            'success',
            'Project published. The community can now review it.'
        );
    }

    public function archive(Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $project->update([
            'status' => 'archived',
        ]);

        return back()->with(
            'success',
            'Project archived.'
        );
    }
}