<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'setting_key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['setting_key', 'setting_value', 'group'];

    /**
     * @var array<string, string|null>|null
     */
    protected static ?array $cache = null;

    public static function allCached(): array
    {
        if (static::$cache === null) {
            static::$cache = static::query()->pluck('setting_value', 'setting_key')->all();
        }

        return static::$cache;
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();

        if (! array_key_exists($key, $all) || $all[$key] === null) {
            return $default;
        }

        return $all[$key];
    }

    public static function setValue(string $key, mixed $value, ?string $group = null): void
    {
        static::query()->updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => is_array($value) ? json_encode($value) : $value, 'group' => $group]
        );

        static::$cache = null;
    }

    public static function flushCache(): void
    {
        static::$cache = null;
    }
}
