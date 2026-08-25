<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'category_id', 'title', 'slug', 'description', 'feedback_request', 'status', 'visibility', 'is_featured', 'published_at'];

    protected function casts(): array { return ['is_featured' => 'boolean', 'published_at' => 'datetime']; }

    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function tags(): BelongsToMany { return $this->belongsToMany(Tag::class)->withPivot('created_at'); }
    public function reviewCategories(): BelongsToMany { return $this->belongsToMany(ReviewCategory::class)->withTimestamps(); }
    public function versions(): HasMany { return $this->hasMany(ProjectVersion::class); }
    public function favorites(): HasMany { return $this->hasMany(Favorite::class); }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }
}
