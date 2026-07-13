<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

/**
 * Behaves like Laravel's built-in 'encrypted' cast, except a value that can't
 * be decrypted (e.g. plain text inserted directly into the DB, bypassing the
 * app — or data encrypted under a since-rotated APP_KEY) returns null instead
 * of throwing a DecryptException and crashing the whole request.
 *
 * Use it exactly like the built-in cast:
 *   protected function casts(): array
 *   {
 *       return ['smtp_password' => \App\Casts\SafeEncrypted::class];
 *   }
 */
class SafeEncrypted implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (DecryptException $e) {
            Log::warning("Could not decrypt attribute [{$key}] on ".get_class($model)." #{$model->getKey()} — value may be plain text or encrypted under a different APP_KEY. Please re-save it via the admin form.");

            return null;
        }
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return $value === null ? null : Crypt::encryptString($value);
    }
}