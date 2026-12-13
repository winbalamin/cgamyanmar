<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'type'];

    /** All settings as a flat key => value array, cached for the request cycle. */
    public static function all_(): array
    {
        return Cache::rememberForever('cga.settings', function () {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::all_()[$key] ?? $default;
    }

    public static function put(string $key, ?string $value, string $group = 'general', string $type = 'text'): void
    {
        static::updateOrCreate(['key' => $key], compact('value', 'group', 'type'));
        Cache::forget('cga.settings');
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('cga.settings'));
        static::deleted(fn () => Cache::forget('cga.settings'));
    }
}
