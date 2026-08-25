<?php

namespace App\Services;

use App\Models\ProjectVersion;
use App\Models\Review;
use App\Models\ReviewCategory;

class ScoreCalculationService
{
    public function calculateReviewScore(array $scores): float
    {
        $weights = ReviewCategory::query()
            ->whereIn('id', collect($scores)->pluck('review_category_id'))
            ->pluck('default_weight', 'id');

        $totalWeight = 0.0;
        $weightedScore = 0.0;

        foreach ($scores as $score) {
            $weight = (float) ($weights[$score['review_category_id']] ?? 0);

            $totalWeight += $weight;
            $weightedScore += $score['score'] * $weight;
        }

        if ($totalWeight === 0.0) {
            return round(collect($scores)->avg('score'), 2);
        }

        return round($weightedScore / $totalWeight, 2);
    }

    public function calculateVersionScore(ProjectVersion $version): ?float
    {
        $score = $version->reviews()
            ->where('status', 'published')
            ->whereNotNull('overall_score')
            ->avg('overall_score');

        return $score === null ? null : round((float) $score, 2);
    }

    public function compareVersions(ProjectVersion $older, ProjectVersion $newer): array
    {
        $olderScore = $this->calculateVersionScore($older);
        $newerScore = $this->calculateVersionScore($newer);

        return [
            'older_score' => $olderScore,
            'newer_score' => $newerScore,
            'difference' => $olderScore === null || $newerScore === null ? null : round($newerScore - $olderScore, 2),
        ];
    }
}
