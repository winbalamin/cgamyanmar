<?php

namespace App\Models\Concerns;

/**
 * Helpers for the `_my` / `_en` column pairs used across CGA content models.
 */
trait HasTranslations
{
    /** Value for the given base field in the current locale, falling back to the other. */
    public function tr(string $base, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $other = $locale === 'my' ? 'en' : 'my';

        $primary  = $this->getAttribute($base . '_' . $locale);
        $fallback = $this->getAttribute($base . '_' . $other);

        return filled($primary) ? $primary : (filled($fallback) ? $fallback : null);
    }

    /** The stored value in a specific locale only — used by the admin forms. */
    public function raw(string $base, string $locale): ?string
    {
        return $this->getAttribute($base . '_' . $locale);
    }
}
