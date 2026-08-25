<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request, string $type, int $id): JsonResponse
    {
        $data = $request->validate([
            'reason' => ['required', Rule::in(['harassment', 'spam', 'irrelevant_feedback', 'copied_content', 'inappropriate_content'])],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $model = match ($type) {
            'project' => Project::findOrFail($id),
            'review' => Review::findOrFail($id),
            'user' => User::findOrFail($id),
            default => abort(404),
        };

        $report = $model->reports()->create([
            'reporter_id' => $request->user()->id,
            'reason' => $data['reason'],
            'description' => $data['description'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json($report, 201);
    }
}
