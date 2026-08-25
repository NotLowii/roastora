<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\ReputationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ReviewVoteController extends Controller
{
    public function store(Review $review, ReputationService $reputation): JsonResponse
    {
        abort_if($review->reviewer_id === request()->user()->id, 403);

        DB::table('review_votes')->updateOrInsert(
            ['review_id' => $review->id, 'user_id' => request()->user()->id],
            ['vote_type' => 'helpful', 'created_at' => now(), 'updated_at' => now()],
        );

        $reputation->refresh($review->reviewer);

        return response()->json(['message' => 'Review marked helpful.'], 201);
    }

    public function destroy(Review $review, ReputationService $reputation): JsonResponse
    {
        DB::table('review_votes')
            ->where('review_id', $review->id)
            ->where('user_id', request()->user()->id)
            ->delete();

        $reputation->refresh($review->reviewer);

        return response()->json(status: 204);
    }
}
