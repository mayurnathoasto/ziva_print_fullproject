<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PricingSetting extends Model
{
    protected $fillable = ['key', 'value', 'label', 'category', 'unit', 'description'];

    protected $casts = [
        'value' => 'float',
    ];

    /**
     * Get a single setting value by key (cached for 60 min).
     */
    public static function get(string $key, float $default = 0): float
    {
        return Cache::remember("pricing_{$key}", 3600, function () use ($key, $default) {
            return (float) static::where('key', $key)->value('value') ?? $default;
        });
    }

    /**
     * Update a setting and clear its cache.
     */
    public static function set(string $key, float $value): void
    {
        static::where('key', $key)->update(['value' => $value]);
        Cache::forget("pricing_{$key}");
    }

    /**
     * Get all settings grouped by category.
     */
    public static function allGrouped(): array
    {
        return static::orderBy('category')->orderBy('id')->get()
            ->groupBy('category')
            ->toArray();
    }
}
