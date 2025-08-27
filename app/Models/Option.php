<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Option extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'value'
    ];

    // Methods
    public static function getValue(string $name, $default = null)
    {
        $option = static::where('name', $name)->first();
        return $option ? $option->value : $default;
    }

    public static function setValue(string $name, $value): void
    {
        static::updateOrCreate(
            ['name' => $name],
            ['value' => $value]
        );
    }

    public static function getMultiple(array $names, array $defaults = []): array
    {
        $options = static::whereIn('name', $names)->pluck('value', 'name')->toArray();
        return array_merge($defaults, $options);
    }

    public static function setMultiple(array $values): void
    {
        foreach ($values as $name => $value) {
            static::setValue($name, $value);
        }
    }
}
