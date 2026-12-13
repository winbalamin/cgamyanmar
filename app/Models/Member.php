<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'name_my', 'name_en', 'position_my', 'position_en', 'category',
        'photo', 'email', 'phone', 'bio_my', 'bio_en', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public const CATEGORIES = [
        'patron'    => ['my' => 'နာယကကြီးများ', 'en' => 'Patrons'],
        'executive' => ['my' => 'အလုပ်အမှုဆောင် (အဓိက)', 'en' => 'Executive Committee'],
        'committee' => ['my' => 'အလုပ်အမှုဆောင် အဖွဲ့ဝင်များ', 'en' => 'Committee Members'],
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeCategory($q, string $category)
    {
        return $q->where('category', $category);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function getName(): string
    {
        return $this->pick('name');
    }

    public function getPosition(): string
    {
        return $this->pick('position') ?? '';
    }

    /** Pick the current-locale column, falling back to the other language. */
    public function pick(string $base): ?string
    {
        $loc = app()->getLocale();
        $primary  = $this->{$base . '_' . $loc} ?? null;
        $fallback = $this->{$base . '_' . ($loc === 'my' ? 'en' : 'my')} ?? null;

        return $primary ?: $fallback;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    /** Initials used when no portrait is uploaded. */
    public function getInitialsAttribute(): string
    {
        $name = trim($this->name_en ?: $this->name_my);
        $parts = preg_split('/\s+/u', $name) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $initials .= mb_substr($p, 0, 1);
        }

        return mb_strtoupper($initials ?: '?');
    }
}
