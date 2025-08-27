<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConfigMomo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'config_momo';

    protected $fillable = [
        'key',
        'value'
    ];

    // Methods
    public static function getValue(string $key, $default = null): ?string
    {
        $config = static::where('key', $key)->first();
        return $config ? $config->value : $default;
    }

    public static function setValue(string $key, string $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
