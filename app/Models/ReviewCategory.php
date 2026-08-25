<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReviewCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'default_weight', 'is_active', 'sort_order'];

    protected function casts(): array { return ['default_weight' => 'decimal:2', 'is_active' => 'boolean']; }

    public function projects(): BelongsToMany { return $this->belongsToMany(Project::class)->withTimestamps(); }

    public function scores(): HasMany { return $this->hasMany(ReviewScore::class); }
}
