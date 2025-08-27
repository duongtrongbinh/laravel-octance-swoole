<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Card extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'username',
        'loaithe',
        'menhgia',
        'thucnhan',
        'seri',
        'pin',
        'createdate',
        'status',
        'note'
    ];

    protected $casts = [
        'menhgia' => 'decimal:2',
        'thucnhan' => 'decimal:2',
        'createdate' => 'datetime'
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
        return $query->where('status', $status);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('loaithe', $type);
    }

    // Methods
    public static function generateCode(): string
    {
        return strtoupper(uniqid());
    }

    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function calculateThucNhan(): float
    {
        // Implement your business logic here
        return $this->menhgia * 0.97; // Example: 3% fee
    }
}
