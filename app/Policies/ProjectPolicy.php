<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        return $project->visibility === 'public' || $project->user_id === $user->id || $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        // Creating and reviewing are community capabilities, not exclusive roles.
        return $user->status === 'active';
    }

    public function update(User $user, Project $project): bool
    {
        return $project->user_id === $user->id || $user->role === 'admin';
    }

    public function delete(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    public function publish(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }
}
