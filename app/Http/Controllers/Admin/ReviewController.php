<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::query()
            ->with('reviewer')
            ->latest()
            ->paginate(15);

        return view('admin.reviews.index', [
            'reviews' => $reviews,
        ]);
    }

    public function destroy(Review $review): RedirectResponse
    {
        try {
            $review->delete();

            return back()->with('success', 'Review deleted successfully.');
        } catch (Throwable $e) {
            return back()->with(
                'error',
                'This review could not be deleted.'
            );
        }
    }
}