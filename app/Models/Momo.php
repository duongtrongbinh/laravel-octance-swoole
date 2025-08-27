<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Momo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'request_id',
        'tranId',
        'partnerId',
        'partnerName',
        'amount',
        'comment',
        'time',
        'username',
        'status'
    ];

    protected $casts = [
        'time' => 'datetime',
        'amount' => 'decimal:2'
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'xuly');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'hoantat');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Methods
    public static function generateRequestId(): string
    {
        do {
            $requestId = Str::random(64);
        } while (static::where('request_id', $requestId)->exists());

        return $requestId;
    }

    public function isPending(): bool
    {
        return $this->status === 'xuly';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'hoantat';
    }

    public function complete(): void
    {
        if (!$this->isPending()) {
            throw new \Exception('Transaction is not pending');
        }

        \DB::transaction(function () {
            $this->update(['status' => 'hoantat']);

            if ($this->username) {
                $user = $this->user;
                $user->addMoney($this->amount);

                DongTien::log(
                    $user->username,
                    $user->money - $this->amount,
                    $this->amount,
                    $user->money,
                    "Nạp tiền qua Momo - {$this->tranId}"
                );
            }
        });
    }
}
