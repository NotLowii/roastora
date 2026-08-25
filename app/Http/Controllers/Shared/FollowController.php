<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FollowController extends Controller
{
    public function store(User $user): JsonResponse
    {
        $follower = request()->user();

        if ($follower->is($user)) {
            throw ValidationException::withMessages([
                'user' => 'You cannot follow yourself.',
            ]);
        }

        DB::table('follows')->updateOrInsert(
            ['follower_id' => $follower->id, 'followed_user_id' => $user->id],
            ['created_at' => now()],
        );

        return response()->json(['message' => 'User followed.'], 201);
    }

    public function destroy(User $user): JsonResponse
    {
        DB::table('follows')
            ->where('follower_id', request()->user()->id)
            ->where('followed_user_id', $user->id)
            ->delete();

        return response()->json(status: 204);
    }
}
