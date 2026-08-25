<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Scorecard extends Model
{
    protected $fillable = ['project_version_id', 'overall_score', 'image_path', 'share_token', 'is_public', 'generated_at'];

    protected function casts(): array { return ['overall_score' => 'decimal:2', 'is_public' => 'boolean', 'generated_at' => 'datetime']; }

    public function projectVersion(): BelongsTo { return $this->belongsTo(ProjectVersion::class); }
}
