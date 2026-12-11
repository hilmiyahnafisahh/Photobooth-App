<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $incrementing = false;
    public $timestamps = false;
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'countdown_seconds' => 10,
        'max_takes' => 10,
        'max_retakes' => 4,
        'idle_timeout' => 60,
        'download_expiry_days' => 30,
    ];

    public static function get(string $key): int
    {
        return (int) (static::find($key)?->value ?? self::DEFAULTS[$key]);
    }

    public static function all_(): array
    {
        $out = [];
        foreach (array_keys(self::DEFAULTS) as $k) {
            $out[$k] = static::get($k);
        }
        return $out;
    }
}
