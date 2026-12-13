<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryPhoto extends Model
{
    protected $fillable = ['gallery_id', 'path', 'caption_my', 'caption_en', 'sort_order'];

    public function gallery(): BelongsTo
    {
        return $this->belongsTo(Gallery::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    public function getCaption(): ?string
    {
        $loc = app()->getLocale();

        return ($this->{'caption_' . $loc} ?? null) ?: ($this->{'caption_' . ($loc === 'my' ? 'en' : 'my')} ?? null);
    }
}
