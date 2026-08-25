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
use Illuminate\Support\Facades\DB;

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
                'integer',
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

            /*
            |--------------------------------------------------------------------------
            | New gallery images
            |--------------------------------------------------------------------------
            */

            'images' => [
                'nullable',
                'array',
                'max:8',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        DB::transaction(function () use ($project, $request, $data): void {

            /*
            |--------------------------------------------------------------------------
            | Update project information
            |--------------------------------------------------------------------------
            */

            $project->update([
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'],
                'feedback_request' => $data['feedback_request'] ?? null,
                'visibility' => $data['visibility'],
            ]);


            /*
            |--------------------------------------------------------------------------
            | Sync tags
            |--------------------------------------------------------------------------
            */

            $project->tags()->sync(
                $data['tag_ids'] ?? []
            );


            /*
            |--------------------------------------------------------------------------
            | Sync review categories
            |--------------------------------------------------------------------------
            */

            $project->reviewCategories()->sync(
                $data['review_category_ids'] ?? []
            );


            /*
            |--------------------------------------------------------------------------
            | Add new images to the current version
            |--------------------------------------------------------------------------
            */

            $images = $request->file('images', []);


            if (!empty($images)) {

                $version = $project->versions()
                    ->where('is_current', true)
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | If somehow there is no current version, create one.
                |--------------------------------------------------------------------------
                */

                if (!$version) {

                    $version = $project->versions()->create([
                        'version_number' => ((int) $project->versions()->max('version_number')) + 1,
                        'version_label' => 'Version ' . (
                            ((int) $project->versions()->max('version_number')) + 1
                        ),
                        'description' => $project->description,
                        'feedback_request' => $project->feedback_request,
                        'is_current' => true,
                    ]);
                }


                /*
                |--------------------------------------------------------------------------
                | Get the current highest sort order
                |--------------------------------------------------------------------------
                */

                $sortOrder = (int) $version->media()->max('sort_order');


                foreach ($images as $image) {

                    $sortOrder++;

                    $path = $image->store(
                        "projects/{$project->id}/versions/{$version->id}",
                        'public'
                    );


                    $version->media()->create([
                        'file_path' => $path,
                        'file_name' => $image->getClientOriginalName(),
                        'file_type' => $image->getClientMimeType(),
                        'media_type' => 'image',
                        'sort_order' => $sortOrder,
                    ]);
                }
            }
        });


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