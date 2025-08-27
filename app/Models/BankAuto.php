<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class BankAuto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bank_auto';

    protected $fillable = [
        'tid',
        'description',
        'amount',
        'cusum_balance',
        'time',
        'bank_sub_acc_id',
        'username'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'cusum_balance' => 'decimal:2',
        'time' => 'datetime'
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
        return $query->whereBetween('time', [$from, $to]);
    }

    // Methods
    public static function findByTid(string $tid): ?self
    {
        return static::where('tid', $tid)->first();
    }
}
