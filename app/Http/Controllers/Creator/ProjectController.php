<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Creator\StoreProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = request()->user()->projects()
            ->with(['category', 'tags', 'versions'])
            ->latest()
            ->paginate(15);

        return response()->json($projects);
    }

    public function store(StoreProjectRequest $request, ProjectService $projects): JsonResponse
    {
        $project = $projects->create($request->user(), $request->validated());

        return response()->json($project->load(['category', 'tags', 'reviewCategories']), 201);
    }

    public function show(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        return response()->json($project->load(['category', 'tags', 'reviewCategories', 'versions']));
    }

    public function publish(Project $project): JsonResponse
    {
        $this->authorize('publish', $project);

        $project->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return response()->json($project->fresh());
    }

    public function archive(Project $project): JsonResponse
    {
        $this->authorize('update', $project);
        $project->update(['status' => 'archived']);

        return response()->json($project->fresh());
    }
}
