<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AppSetting extends Model
{
    protected $table = 'app_settings';

    protected $fillable = [
        'key',
        'value',
        'description',
    ];

    public static function getValue(string $key, $default = null): mixed
    {
        $cacheKey = 'app_setting:'.$key;

        return Cache::rememberForever($cacheKey, function () use ($key, $default) {
            if (! Schema::hasTable('app_settings')) {
                return $default;
            }

            $record = static::query()->where('key', $key)->first();

            return $record ? $record->value : $default;
        });
    }

    public static function getIntArray(string $key, array $default = []): array
    {
        $value = static::getValue($key);

        if ($value === null || $value === '') {
            return $default;
        }

        return array_values(array_filter(
            array_map(static fn (string $id): int => (int) trim($id), explode(',', (string) $value)),
            static fn (int $id): bool => $id > 0
        ));
    }

    public static function setValue(string $key, $value, ?string $description = null): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'description' => $description,
            ]
        );

        Cache::forget('app_setting:'.$key);
    }
}
