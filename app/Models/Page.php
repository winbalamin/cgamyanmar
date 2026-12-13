<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug', 'title_my', 'title_en', 'body_my', 'body_en',
        'meta_description', 'is_published', 'sort_order',
    ];

    protected $casts = ['is_published' => 'boolean'];

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    public function getTitle(): string
    {
        return $this->pick('title') ?? '';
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
}
