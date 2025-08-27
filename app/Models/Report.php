<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'username',
        'dichvu',
        'taikhoan',
        'lydo',
        'thoigian',
        'trangthai',
        'ghichu',
        'code',
        'shop'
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

    public function scopeByStatus($query, string $status)
    {
        return $query->where('trangthai', $status);
    }

    public function scopePending($query)
    {
        return $query->where('trangthai', 'pending');
    }

    public function scopeResolved($query)
    {
        return $query->where('trangthai', 'resolved');
    }

    // Methods
    public static function report(
        string $username,
        string $dichvu,
        string $taikhoan,
        string $lydo,
        ?string $code = null,
        ?string $shop = null
    ): self {
        return static::create([
            'username' => $username,
            'dichvu' => $dichvu,
            'taikhoan' => $taikhoan,
            'lydo' => $lydo,
            'thoigian' => now()->format('Y-m-d H:i:s'),
            'trangthai' => 'pending',
            'code' => $code,
            'shop' => $shop
        ]);
    }

    public function resolve(string $note): void
    {
        $this->update([
            'trangthai' => 'resolved',
            'ghichu' => $note
        ]);
    }

    public function reject(string $note): void
    {
        $this->update([
            'trangthai' => 'rejected',
            'ghichu' => $note
        ]);
    }

    public function isPending(): bool
    {
        return $this->trangthai === 'pending';
    }

    public function isResolved(): bool
    {
        return $this->trangthai === 'resolved';
    }

    public function isRejected(): bool
    {
        return $this->trangthai === 'rejected';
    }
}
