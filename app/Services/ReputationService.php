<?php

namespace App\Services;

use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReputationService
{
    public function refresh(User $reviewer): void
    {
        $reviewsCompleted = $reviewer->reviews()
            ->where('status', 'published')
            ->count();

        $helpfulVotes = DB::table('review_votes')
            ->join('reviews', 'reviews.id', '=', 'review_votes.review_id')
            ->where('reviews.reviewer_id', $reviewer->id)
            ->where('review_votes.vote_type', 'helpful')
            ->count();

        $reputationScore = ($reviewsCompleted * 5) + ($helpfulVotes * 2);
        $level = match (true) {
            $reputationScore >= 150 => 'trusted_critic',
            $reputationScore >= 40 => 'active_critic',
            default => 'new_critic',
        };

        DB::table('reviewer_reputations')->updateOrInsert(
            ['user_id' => $reviewer->id],
            [
                'reputation_score' => $reputationScore,
                'reviews_completed' => $reviewsCompleted,
                'helpful_votes_received' => $helpfulVotes,
                'reviewer_level' => $level,
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );
    }
}
