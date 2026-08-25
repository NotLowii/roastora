<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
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

            /*
            |--------------------------------------------------------------------------
            | Tags
            |--------------------------------------------------------------------------
            */

            $project->tags()->sync(
                $data['tag_ids'] ?? []
            );

            /*
            |--------------------------------------------------------------------------
            | Review Categories
            |--------------------------------------------------------------------------
            */

            $reviewCategoryIds = $data['review_category_ids'] ?? [];

            if (empty($reviewCategoryIds)) {
                $reviewCategoryIds = \App\Models\ReviewCategory::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->pluck('id')
                    ->all();
            }

            $project->reviewCategories()->sync($reviewCategoryIds);

            /*
            |--------------------------------------------------------------------------
            | Create Version 1
            |--------------------------------------------------------------------------
            */

            $version = $project->versions()->create([
                'version_number' => 1,
                'version_label' => 'Version 1',
                'description' => $data['description'],
                'live_url' => $data['live_url'] ?? null,
                'repository_url' => $data['repository_url'] ?? null,
                'feedback_request' => $data['feedback_request'] ?? null,
                'is_current' => true,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Upload Project Images
            |--------------------------------------------------------------------------
            */

            if (!empty($data['images'])) {

                foreach ($data['images'] as $index => $image) {

                    if (!$image instanceof UploadedFile) {
                        continue;
                    }

                    $path = $image->store(
                        "projects/{$project->id}/versions/{$version->id}",
                        'public'
                    );

                    $version->media()->create([
                        'file_path' => $path,
                        'file_name' => $image->getClientOriginalName(),
                        'file_type' => $image->getMimeType(),
                        'media_type' => 'image',
                        'sort_order' => $index,
                    ]);
                }
            }

            return $project->load([
                'category',
                'tags',
                'reviewCategories',
                'versions.media',
            ]);
        });
    }

    private function uniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'project';

        $slug = $baseSlug;
        $suffix = 2;

        while (
            Project::withTrashed()
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }
}