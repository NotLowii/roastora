<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewCommentController extends Controller
{
    public function store(
        Request $request,
        Review $review
    ): RedirectResponse {
        $data = $request->validate([
            'body' => [
                'required',
                'string',
                'max:3000',
            ],

            'parent_id' => [
                'nullable',
                'integer',
                'exists:review_comments,id',
            ],
        ]);

        $parentId = $data['parent_id'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | If this is a reply, make sure the parent belongs to this review.
        |--------------------------------------------------------------------------
        */

        if ($parentId) {
            $parent = ReviewComment::query()
                ->where('id', $parentId)
                ->where('review_id', $review->id)
                ->firstOrFail();

            /*
            | Keep the discussion one level deep.
            | Replying to a reply attaches to the original comment.
            */

            if ($parent->parent_id !== null) {
                $parentId = $parent->parent_id;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Create a comment.
        |
        | There is NO "one comment per user" restriction.
        | A user can post as many comments/replies as they want.
        |--------------------------------------------------------------------------
        */

        $review->comments()->create([
            'user_id' => $request->user()->id,
            'parent_id' => $parentId,
            'body' => $data['body'],
        ]);

        return back()->with(
            'success',
            $parentId
                ? 'Reply posted.'
                : 'Comment posted.'
        );
    }

    public function destroy(
        Request $request,
        ReviewComment $comment
    ): RedirectResponse {
        abort_unless(
            $comment->user_id === $request->user()->id ||
            $request->user()->role === 'admin',
            403
        );

        $comment->delete();

        return back()->with(
            'success',
            'Comment deleted.'
        );
    }
}