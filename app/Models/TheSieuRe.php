<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TheSieuRe extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'thesieure';

    protected $fillable = [
        'username',
        'magiaodich',
        'sotien',
        'noidung',
        'time',
        'status',
        'message'
    ];

    protected $casts = [
        'sotien' => 'decimal:2',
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

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Methods
    public static function findByMaGiaoDich(string $magiaodich): ?self
    {
        return static::where('magiaodich', $magiaodich)->first();
    }

    public function process(): void
    {
        if (!$this->isPending()) {
            throw new \Exception('Transaction is not pending');
        }

        \DB::transaction(function () {
            $this->update(['status' => 'success']);

            if ($this->username) {
                $user = $this->user;
                $user->addMoney($this->sotien);

                DongTien::log(
                    $user->username,
                    $user->money - $this->sotien,
                    $this->sotien,
                    $user->money,
                    "Nạp tiền qua TheSieuRe - {$this->magiaodich}"
                );
            }
        });
    }

    public function reject(string $message): void
    {
        if (!$this->isPending()) {
            throw new \Exception('Transaction is not pending');
        }

        $this->update([
            'status' => 'failed',
            'message' => $message
        ]);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }
}
