<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static array $cache = [];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (array_key_exists($key, self::$cache)) {
            return self::$cache[$key];
        }

        try {
            if (!Schema::hasTable('settings')) {
                return $default;
            }
            $val = self::where('key', $key)->value('value');
            self::$cache[$key] = $val ?? $default;
            return self::$cache[$key];
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
        self::$cache[$key] = $value;
    }
}
