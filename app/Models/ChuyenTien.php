<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChuyenTien extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'chuyentien';

    protected $fillable = [
        'nguoinhan',
        'nguoichuyen',
        'sotien',
        'thoigian',
        'lydo'
    ];

    protected $casts = [
        'sotien' => 'decimal:2',
        'thoigian' => 'datetime'
    ];

    // Relations
    public function nguoiNhan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nguoinhan', 'username');
    }

    public function nguoiChuyen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nguoichuyen', 'username');
    }

    // Scopes
    public function scopeByNguoiNhan($query, string $username)
    {
        return $query->where('nguoinhan', $username);
    }

    public function scopeByNguoiChuyen($query, string $username)
    {
        return $query->where('nguoichuyen', $username);
    }

    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('thoigian', [$from, $to]);
    }

    // Methods
    public static function transfer(User $from, User $to, float $amount, string $reason = null): self
    {
        if (!$from->canAfford($amount)) {
            throw new \Exception('Insufficient funds');
        }

        $transfer = new static([
            'nguoichuyen' => $from->username,
            'nguoinhan' => $to->username,
            'sotien' => $amount,
            'thoigian' => now(),
            'lydo' => $reason
        ]);

        \DB::transaction(function () use ($from, $to, $amount, $transfer) {
            $from->subtractMoney($amount);
            $to->addMoney($amount);
            $transfer->save();
        });

        return $transfer;
    }
}
