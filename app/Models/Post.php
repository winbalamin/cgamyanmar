<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'slug', 'title_my', 'title_en', 'excerpt_my', 'excerpt_en',
        'body_my', 'body_en', 'cover_image', 'category', 'published_at', 'is_published',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public const CATEGORIES = [
        'news'        => ['my' => 'သတင်း', 'en' => 'News'],
        'announcement' => ['my' => 'ကြေညာချက်', 'en' => 'Announcement'],
        'achievement' => ['my' => 'အောင်မြင်မှု', 'en' => 'Achievement'],
    ];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)
            ->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function getTitle(): string
    {
        return $this->pick('title') ?? '';
    }

    public function getExcerpt(): ?string
    {
        return $this->pick('excerpt');
    }

    public function getBody(): ?string
    {
        return $this->pick('body');
    }

    public function pick(string $base): ?string
    {
        $loc = app()->getLocale();
        $primary  = $this->{$base . '_' . $loc} ?? null;
        $fallback = $this->{$base . '_' . ($loc === 'my' ? 'en' : 'my')} ?? null;

        return $primary ?: $fallback;
    }

    public function getCategoryLabelAttribute(): string
    {
        $c = self::CATEGORIES[$this->category] ?? ['my' => $this->category, 'en' => $this->category];

        return $c[app()->getLocale()] ?? $c['en'];
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : null;
    }
}
