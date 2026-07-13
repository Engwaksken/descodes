<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AiIntegration extends Model
{
    protected $fillable = [
        'name', 'provider', 'api_key', 'api_endpoint', 'model',
        'is_active', 'notes', 'last_tested_at', 'last_test_result',
    ];

    protected $hidden = ['api_key'];

    protected function casts(): array
    {
        return [
            'api_key' => \App\Casts\SafeEncrypted::class,
            'is_active' => 'boolean',
            'last_tested_at' => 'datetime',
        ];
    }

    /** Built-in provider presets: default API base + chat/completions path per provider. */
    public static function providerPresets(): array
    {
        return [
            'openai' => [
                'label' => 'OpenAI',
                'default_endpoint' => 'https://api.openai.com/v1',
                'default_model' => 'gpt-4o-mini',
            ],
            'anthropic' => [
                'label' => 'Anthropic (Claude)',
                'default_endpoint' => 'https://api.anthropic.com/v1',
                'default_model' => 'claude-sonnet-5',
            ],
            'gemini' => [
                'label' => 'Google Gemini',
                'default_endpoint' => 'https://generativelanguage.googleapis.com/v1beta',
                'default_model' => 'gemini-1.5-flash',
            ],
            'custom' => [
                'label' => 'Custom / Other (OpenAI-compatible)',
                'default_endpoint' => '',
                'default_model' => '',
            ],
        ];
    }

    /** The single integration currently marked active, if any (cached). */
    public static function active(): ?self
    {
        return Cache::remember('ai_integrations.active', 3600, function () {
            return static::where('is_active', true)->latest()->first();
        });
    }

    public static function forgetCache(): void
    {
        Cache::forget('ai_integrations.active');
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::forgetCache());
        static::deleted(fn () => static::forgetCache());
    }
}