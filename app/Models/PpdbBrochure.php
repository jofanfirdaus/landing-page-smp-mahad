<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PpdbBrochure extends Model
{
    protected $fillable = ['title', 'description', 'file', 'sort_order', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderByDesc('id');
    }

    public function getIsPdfAttribute(): bool
    {
        return str_ends_with(strtolower($this->file), '.pdf');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->file);
    }
}