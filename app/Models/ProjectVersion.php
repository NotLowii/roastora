<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectVersion extends Model
{
    protected $fillable = ['project_id', 'version_number', 'version_label', 'description', 'live_url', 'repository_url', 'feedback_request', 'is_current', 'published_at'];

    protected function casts(): array { return ['is_current' => 'boolean', 'published_at' => 'datetime']; }

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function media(): HasMany { return $this->hasMany(ProjectMedia::class); }
    public function reviews(): HasMany { return $this->hasMany(Review::class); }
    public function scorecards(): HasMany { return $this->hasMany(Scorecard::class); }
}
