<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    protected $fillable = [
        'code', 'event_date', 'title_my', 'title_en', 'speaker_my', 'speaker_en',
        'format', 'cpd_hours', 'attendees', 'cover_image', 'summary_my', 'summary_en',
        'registration_url', 'is_published',
    ];

    protected $casts = [
        'event_date'   => 'date',
        'cpd_hours'    => 'decimal:1',
        'is_published' => 'boolean',
    ];

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    public function scopeUpcoming($q)
    {
        return $q->published()->whereDate('event_date', '>=', today())->orderBy('event_date');
    }

    public function scopePast($q)
    {
        return $q->published()->whereDate('event_date', '<', today())->orderByDesc('event_date');
    }

    public function getTitle(): string
    {
        return $this->pick('title') ?? '';
    }

    public function getSpeaker(): string
    {
        return $this->pick('speaker') ?? '';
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

    /** Registration always happens on the separate CPD system. */
    public function getRegisterUrlAttribute(): string
    {
        return $this->registration_url
            ?: config('cga.cpd_url') . '/register';
    }
}
