<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Giftcode extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'username',
        'code',
        'thoigian',
        'sotien',
        'ghichu',
        'capnhat'
    ];

    protected $casts = [
        'sotien' => 'decimal:2',
        'thoigian' => 'datetime',
        'capnhat' => 'datetime'
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    // Scopes
    public function scopeUnused($query)
    {
        return $query->whereNull('username');
    }

    public function scopeUsed($query)
    {
        return $query->whereNotNull('username');
    }

    // Methods
    public static function generateCode(int $length = 12): string
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public static function create(float $amount, ?string $note = null): self
    {
        return static::query()->create([
            'code' => static::generateCode(),
            'sotien' => $amount,
            'ghichu' => $note,
            'thoigian' => now()
        ]);
    }

    public function redeem(User $user): bool
    {
        if ($this->isUsed()) {
            throw new \Exception('Giftcode has already been used');
        }

        \DB::transaction(function () use ($user) {
            $this->update([
                'username' => $user->username,
                'capnhat' => now()
            ]);

            $user->addMoney($this->sotien);
            
            DongTien::log(
                $user->username,
                $user->money - $this->sotien,
                $this->sotien,
                $user->money,
                "Sử dụng giftcode {$this->code}"
            );
        });

        return true;
    }

    public function isUsed(): bool
    {
        return !is_null($this->username);
    }
}
