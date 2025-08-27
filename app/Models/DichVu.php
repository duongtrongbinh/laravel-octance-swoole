<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class DichVu extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dichvu';

    protected $fillable = [
        'username',
        'dichvu',
        'gia',
        'loai',
        'thoigian',
        'mota',
        'display',
        'capnhat',
        'mua_toi_da',
        'quocgia',
        'mua_toi_thieu',
        'luuy',
        'stt',
        'check_live'
    ];

    protected $casts = [
        'gia' => 'decimal:2',
        'thoigian' => 'datetime',
        'capnhat' => 'datetime',
        'mua_toi_da' => 'integer',
        'mua_toi_thieu' => 'integer',
        'stt' => 'integer'
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'loai', 'title');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'id_dichvu');
    }

    // Attributes
    protected function display(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => strtoupper($value),
            set: fn (string $value) => strtoupper($value),
        );
    }

    protected function checkLive(): Attribute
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

    public function scopeLive($query)
    {
        return $query->where('check_live', 'ON');
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('loai', $category);
    }

    // Methods
    public function isVisible(): bool
    {
        return $this->display === 'SHOW';
    }

    public function isLive(): bool
    {
        return $this->check_live === 'ON';
    }

    public function canBuy(int $quantity): bool
    {
        return $quantity >= $this->mua_toi_thieu && 
               ($this->mua_toi_da === null || $quantity <= $this->mua_toi_da);
    }

    public function calculatePrice(int $quantity): float
    {
        return $this->gia * $quantity;
    }
}
