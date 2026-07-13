<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class EmailSetting extends Model
{
    protected $fillable = [
        'smtp_host', 'smtp_port', 'smtp_user', 'smtp_password',
        'smtp_secure', 'from_email', 'from_name', 'is_active',
    ];

    protected $hidden = ['smtp_password'];

    protected function casts(): array
    {
        return [
            'smtp_password' => \App\Casts\SafeEncrypted::class,
            'is_active' => 'boolean',
        ];
    }

    /** There's only ever one active row - fetch it (cached), or null if unconfigured. */
    public static function current(): ?self
    {
        return Cache::remember('email_settings.current', 3600, function () {
            return static::where('is_active', true)->latest()->first();
        });
    }

    public static function forgetCache(): void
    {
        Cache::forget('email_settings.current');
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::forgetCache());
        static::deleted(fn () => static::forgetCache());
    }
}