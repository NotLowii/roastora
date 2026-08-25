<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'description', 'icon', 'is_active'];

    protected function casts(): array { return ['is_active' => 'boolean']; }

    public function reviews(): BelongsToMany { return $this->belongsToMany(Review::class, 'review_badges')->withTimestamps(); }
}
