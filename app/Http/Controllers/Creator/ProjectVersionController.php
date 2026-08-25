<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Creator\StoreProjectVersionRequest;
use App\Models\Project;
use App\Models\ProjectVersion;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ProjectVersionController extends Controller
{
    public function store(StoreProjectVersionRequest $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $version = DB::transaction(function () use ($project, $request): ProjectVersion {
            $version = $project->versions()->create([
                'version_number' => ((int) $project->versions()->max('version_number')) + 1,
                'version_label' => $request->validated('version_label'),
                'description' => $request->validated('description'),
                'live_url' => $request->validated('live_url'),
                'repository_url' => $request->validated('repository_url'),
                'feedback_request' => $request->validated('feedback_request'),
            ]);

            return $version;
        });

        return response()->json($version, 201);
    }

    public function setCurrent(Project $project, ProjectVersion $version): JsonResponse
    {
        $this->authorize('update', $project);
        abort_unless($version->project_id === $project->id, 404);

        DB::transaction(function () use ($project, $version): void {
            $project->versions()->update(['is_current' => false]);
            $version->update(['is_current' => true]);
        });

        return response()->json($version->fresh());
    }
}
