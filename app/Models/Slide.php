<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'media', 'button_label', 'button_url', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getIsVideoAttribute(): bool
    {
        return in_array(strtolower(pathinfo($this->media, PATHINFO_EXTENSION)), ['mp4', 'webm']);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->media);
    }
}