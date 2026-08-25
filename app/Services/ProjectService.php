<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectService
{
    public function create(User $owner, array $data): Project
    {
        return DB::transaction(function () use ($owner, $data): Project {
            $project = Project::create([
                'user_id' => $owner->id,
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'slug' => $this->uniqueSlug($data['title']),
                'description' => $data['description'],
                'feedback_request' => $data['feedback_request'] ?? null,
                'visibility' => $data['visibility'],
                'status' => 'draft',
            ]);

            $project->tags()->sync($data['tag_ids'] ?? []);
            $project->reviewCategories()->sync($data['review_category_ids'] ?? []);

            return $project;
        });
    }

    private function uniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'project';
        $slug = $baseSlug;
        $suffix = 2;

        while (Project::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
