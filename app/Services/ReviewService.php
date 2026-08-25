<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\ProjectVersion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewService
{
    public function __construct(
        private readonly ScoreCalculationService $scoreCalculation,
        private readonly ReputationService $reputation,
    ) {
    }

    public function create(ProjectVersion $version, User $reviewer, array $data): Review
    {
        $version->loadMissing('project.reviewCategories');

        if ($version->project->user_id === $reviewer->id) {
            throw ValidationException::withMessages([
                'review' => 'You cannot review your own project.',
            ]);
        }

        if ($version->reviews()->where('reviewer_id', $reviewer->id)->exists()) {
            throw ValidationException::withMessages([
                'review' => 'You have already reviewed this version.',
            ]);
        }

        $submittedCategoryIds = collect($data['scores'])->pluck('review_category_id')->sort()->values();
        $requestedCategoryIds = $version->project->reviewCategories->pluck('id')->sort()->values();

        if ($requestedCategoryIds->isNotEmpty() && ! $requestedCategoryIds->diff($submittedCategoryIds)->isEmpty()) {
            throw ValidationException::withMessages([
                'scores' => 'Complete every requested review category.',
            ]);
        }

        $activeBadgeIds = Badge::query()
            ->whereIn('id', $data['badge_ids'] ?? [])
            ->where('is_active', true)
            ->pluck('id');

        if ($activeBadgeIds->count() !== count($data['badge_ids'] ?? [])) {
            throw ValidationException::withMessages([
                'badge_ids' => 'One or more selected badges are inactive or invalid.',
            ]);
        }

        return DB::transaction(function () use ($version, $reviewer, $data, $activeBadgeIds): Review {
            $status = $data['status'] ?? 'published';
            $review = $version->reviews()->create([
                'reviewer_id' => $reviewer->id,
                'overall_score' => $this->scoreCalculation->calculateReviewScore($data['scores']),
                'comment' => $data['comment'] ?? null,
                'status' => $status,
                'is_published' => $status === 'published',
                'submitted_at' => $status === 'published' ? now() : null,
            ]);

            $review->scores()->createMany($data['scores']);
            $review->badges()->sync($activeBadgeIds);

            $this->reputation->refresh($reviewer);

            return $review;
        });
    }
}
