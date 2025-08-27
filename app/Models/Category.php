<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'category';

    protected $fillable = [
        'stt',
        'title',
        'display',
        'img'
    ];

    protected $casts = [
        'stt' => 'integer'
    ];

    // Relations
    public function services(): HasMany
    {
        return $this->hasMany(DichVu::class, 'loai', 'title');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'loai', 'title');
    }

    // Attributes
    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => strtoupper($value),
            set: fn (string $value) => strtoupper($value),
        );
    }

    protected function display(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => strtoupper($value),
            set: fn (string $value) => strtoupper($value),
        );
    }

    // Scopes
    public function scopeVisible($query)
    {
        return $query->where('display', 'SHOW');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('stt', 'asc');
    }

    // Methods
    public function isVisible(): bool
    {
        return $this->display === 'SHOW';
    }
}
