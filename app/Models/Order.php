<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'username',
        'seller',
        'dichvu',
        'soluong',
        'sotien',
        'thoigian',
        'loai',
        'id_dichvu',
        'time',
        'ip'
    ];

    protected $casts = [
        'soluong' => 'integer',
        'sotien' => 'decimal:2',
        'thoigian' => 'datetime'
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller', 'username');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'loai', 'title');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(DichVu::class, 'id_dichvu');
    }

    // Attributes
    protected function code(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => strtoupper($value),
            set: fn (string $value) => strtoupper($value),
        );
    }

    // Scopes
    public function scopeByUser($query, string $username)
    {
        return $query->where('username', $username);
    }

    public function scopeBySeller($query, string $seller)
    {
        return $query->where('seller', $seller);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('loai', $category);
    }

    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('thoigian', [$from, $to]);
    }

    // Methods
    public static function generateCode(): string
    {
        return strtoupper(uniqid());
    }

    public function getTotalAmount(): float
    {
        return $this->soluong * $this->sotien;
    }
}
