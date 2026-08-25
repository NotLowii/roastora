<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectMedia extends Model
{
    protected $fillable = ['project_version_id', 'file_path', 'file_name', 'file_type', 'media_type', 'caption', 'sort_order'];

    public function version(): BelongsTo { return $this->belongsTo(ProjectVersion::class, 'project_version_id'); }
}
