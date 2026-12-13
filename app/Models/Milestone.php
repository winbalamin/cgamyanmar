<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    protected $fillable = [
        'year', 'title_my', 'title_en', 'description_my', 'description_en', 'sort_order',
    ];

    public function scopeOrdered($q)
    {
        return $q->orderBy('sort_order')->orderBy('year');
    }

    public function getTitle(): string
    {
        return $this->pick('title') ?? '';
    }

    public function getDescription(): ?string
    {
        return $this->pick('description');
    }

    public function pick(string $base): ?string
    {
        $loc = app()->getLocale();
        $primary  = $this->{$base . '_' . $loc} ?? null;
        $fallback = $this->{$base . '_' . ($loc === 'my' ? 'en' : 'my')} ?? null;

        return $primary ?: $fallback;
    }
}
