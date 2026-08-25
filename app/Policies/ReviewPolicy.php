<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function update(User $user, Review $review): bool
    {
        return $review->reviewer_id === $user->id || $user->role === 'admin';
    }

    public function delete(User $user, Review $review): bool
    {
        return $this->update($user, $review);
    }

    public function moderate(User $user): bool
    {
        return $user->role === 'admin';
    }
}
