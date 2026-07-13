<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['setting_key', 'setting_value'];

    /** Get one setting value (cached), with an optional default */
    public static function get(string $key, string $default = ''): string
    {
        $all = static::allCached();

        return $all[$key] ?? $default;
    }

    /** Set (create or update) a setting and bust the cache */
    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['setting_key' => $key], ['setting_value' => $value]);
        Cache::forget('site_settings');
    }

    /** All settings as a flat [key => value] array, cached for 1 hour */
    public static function allCached(): array
    {
        return Cache::remember('site_settings', 3600, function () {
            return static::query()->pluck('setting_value', 'setting_key')->all();
        });
    }
}
