<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = ['key', 'value', 'updated_by'];

    private static ?array $loaded = null;

    /** Read a setting. Never throws (the site keeps working before the migration has run). */
    public static function value(string $key, ?string $default = null): ?string
    {
        try {
            self::$loaded ??= static::query()->pluck('value', 'key')->all();
        } catch (\Throwable $e) {
            self::$loaded = [];
        }

        $value = self::$loaded[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    public static function put(string $key, ?string $value): static
    {
        self::$loaded = null;

        return static::updateOrCreate(['key' => $key], ['value' => $value, 'updated_by' => auth()->id()]);
    }
}
