<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reviewer\StoreReviewRequest;
use App\Models\ProjectVersion;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, ProjectVersion $version, ReviewService $reviews): JsonResponse
    {
        $review = $reviews->create($version, $request->user(), $request->validated());

        return response()->json($review->load(['scores.category', 'badges']), 201);
    }
}
