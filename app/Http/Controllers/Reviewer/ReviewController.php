<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reviewer\StoreReviewRequest;
use App\Models\ProjectVersion;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(
        StoreReviewRequest $request,
        ProjectVersion $version,
        ReviewService $reviews
    ): RedirectResponse {
        $review = $reviews->create(
            $version,
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('project.public', $version->project_id)
            ->with(
                'success',
                'Your review was submitted successfully.'
            );
    }
}