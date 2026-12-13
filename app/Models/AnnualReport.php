<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnualReport extends Model
{
    protected $fillable = [
        'year', 'title_my', 'title_en', 'file_path',
        'summary_my', 'summary_en', 'is_published',
    ];

    protected $casts = ['is_published' => 'boolean'];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderByDesc('year');
    }

    public function getTitle(): string
    {
        return $this->pick('title') ?? (string) $this->year;
    }

    public function getSummary(): ?string
    {
        return $this->pick('summary');
    }

    public function pick(string $base): ?string
    {
        $loc = app()->getLocale();
        $primary  = $this->{$base . '_' . $loc} ?? null;
        $fallback = $this->{$base . '_' . ($loc === 'my' ? 'en' : 'my')} ?? null;

        return $primary ?: $fallback;
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }
}
