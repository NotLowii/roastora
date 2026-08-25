<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class FavoriteController extends Controller
{
    public function store(Project $project): JsonResponse
    {
        Favorite::firstOrCreate([
            'user_id' => request()->user()->id,
            'project_id' => $project->id,
        ]);

        return response()->json(['message' => 'Project saved.'], 201);
    }

    public function destroy(Project $project): JsonResponse
    {
        Favorite::query()
            ->where('user_id', request()->user()->id)
            ->where('project_id', $project->id)
            ->delete();

        return response()->json(status: 204);
    }
}
