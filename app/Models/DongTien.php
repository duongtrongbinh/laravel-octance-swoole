<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class DongTien extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dongtien';

    protected $fillable = [
        'sotientruoc',
        'sotienthaydoi',
        'sotiensau',
        'thoigian',
        'noidung',
        'username'
    ];

    protected $casts = [
        'sotientruoc' => 'decimal:2',
        'sotienthaydoi' => 'decimal:2',
        'sotiensau' => 'decimal:2',
        'thoigian' => 'datetime'
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    // Scopes
    public function scopeByUser($query, string $username)
    {
        return $query->where('username', $username);
    }

    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('thoigian', [$from, $to]);
    }

    // Methods
    public static function log(
        string $username,
        float $sotientruoc,
        float $sotienthaydoi,
        float $sotiensau,
        string $noidung
    ): self {
        return static::create([
            'username' => $username,
            'sotientruoc' => $sotientruoc,
            'sotienthaydoi' => $sotienthaydoi,
            'sotiensau' => $sotiensau,
            'thoigian' => now(),
            'noidung' => $noidung
        ]);
    }

    public function getAmountChangeType(): string
    {
        return $this->sotienthaydoi > 0 ? 'increase' : 'decrease';
    }

    public function getAmountChangeFormatted(): string
    {
        return ($this->sotienthaydoi > 0 ? '+' : '') . number_format($this->sotienthaydoi, 2);
    }
}
