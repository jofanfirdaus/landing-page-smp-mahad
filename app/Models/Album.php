<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'event_date', 'photos', 'is_published',
    ];

    protected $casts = [
        'photos' => 'array',
        'event_date' => 'date',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->latest('event_date')->latest('id');
    }

    public function getCoverAttribute(): ?string
    {
        return $this->photos[0] ?? null;
    }
}