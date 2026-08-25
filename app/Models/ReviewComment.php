<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReviewComment extends Model
{
    protected $fillable = [
        'review_id',
        'user_id',
        'parent_id',
        'body',
    ];

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            ReviewComment::class,
            'parent_id'
        );
    }

    public function replies(): HasMany
    {
        return $this->hasMany(
            ReviewComment::class,
            'parent_id'
        )->latest();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(
            ReviewComment::class
        );
    }
}