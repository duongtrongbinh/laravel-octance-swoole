<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RutTien extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ruttien';

    protected $fillable = [
        'username',
        'ngan_hang',
        'stk',
        'chu_tai_khoan',
        'sotien',
        'thoigian',
        'trangthai',
        'ghichu'
    ];

    protected $casts = [
        'sotien' => 'decimal:2',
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

    public function scopeByStatus($query, string $status)
    {
        return $query->where('trangthai', $status);
    }

    public function scopePending($query)
    {
        return $query->where('trangthai', 'pending');
    }

    // Methods
    public static function request(
        string $username,
        string $nganHang,
        string $stk,
        string $chuTaiKhoan,
        float $sotien
    ): self {
        $user = User::where('username', $username)->firstOrFail();

        if (!$user->canAfford($sotien)) {
            throw new \Exception('Insufficient funds');
        }

        return \DB::transaction(function () use ($user, $nganHang, $stk, $chuTaiKhoan, $sotien) {
            $user->subtractMoney($sotien);

            DongTien::log(
                $user->username,
                $user->money + $sotien,
                -$sotien,
                $user->money,
                "Yêu cầu rút tiền về {$nganHang} - {$stk}"
            );

            return static::create([
                'username' => $user->username,
                'ngan_hang' => $nganHang,
                'stk' => $stk,
                'chu_tai_khoan' => $chuTaiKhoan,
                'sotien' => $sotien,
                'thoigian' => now(),
                'trangthai' => 'pending'
            ]);
        });
    }

    public function approve(?string $note = null): void
    {
        if (!$this->isPending()) {
            throw new \Exception('Request is not pending');
        }

        $this->update([
            'trangthai' => 'approved',
            'ghichu' => $note
        ]);
    }

    public function reject(?string $note = null): void
    {
        if (!$this->isPending()) {
            throw new \Exception('Request is not pending');
        }

        \DB::transaction(function () use ($note) {
            $this->update([
                'trangthai' => 'rejected',
                'ghichu' => $note
            ]);

            $this->user->addMoney($this->sotien);

            DongTien::log(
                $this->username,
                $this->user->money - $this->sotien,
                $this->sotien,
                $this->user->money,
                "Hoàn tiền rút tiền bị từ chối - {$this->id}"
            );
        });
    }

    public function isPending(): bool
    {
        return $this->trangthai === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->trangthai === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->trangthai === 'rejected';
    }
}
