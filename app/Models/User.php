<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes, HasRoles;

    protected $fillable = [
        'username',
        'password',
        'token',
        'money',
        'level',
        'banned',
        'createdate',
        'email',
        'ref',
        'ref_money',
        'daily',
        'otp',
        'ip',
        'user_agent',
        'device',
        'chietkhau',
        'time',
        'chitieu',
        'total_money',
        'phone',
        'fullname',
        'used_money'
    ];

    protected $hidden = [
        'password',
        'token',
        'otp'
    ];

    protected $casts = [
        'banned' => 'boolean',
        'daily' => 'boolean',
        'money' => 'decimal:2',
        'ref_money' => 'decimal:2',
        'chietkhau' => 'decimal:2',
        'chitieu' => 'decimal:2',
        'total_money' => 'decimal:2',
        'used_money' => 'decimal:2',
        'createdate' => 'datetime'
    ];

    // Relations
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'username', 'username');
    }

    public function soldOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'seller', 'username');
    }

    public function services(): HasMany
    {
        return $this->hasMany(DichVu::class, 'username', 'username');
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ref', 'username');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(User::class, 'ref', 'username');
    }

    // Attributes
    protected function fullname(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucwords($value),
            set: fn (string $value) => strtolower($value),
        );
    }

    protected function level(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => strtolower($value),
            set: fn (string $value) => strtolower($value),
        );
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('banned', false);
    }

    public function scopeAdmin($query)
    {
        return $query->where('level', 'admin');
    }

    public function scopeDaily($query)
    {
        return $query->where('daily', true);
    }

    // Methods
    public function isAdmin(): bool
    {
        return $this->level === 'admin';
    }

    public function isDaily(): bool
    {
        return $this->daily === true;
    }

    public function canAfford(float $amount): bool
    {
        return $this->money >= $amount;
    }

    public function addMoney(float $amount): void
    {
        $this->money += $amount;
        $this->total_money += $amount;
        $this->save();
    }

    public function subtractMoney(float $amount): void
    {
        if (!$this->canAfford($amount)) {
            throw new \Exception('Insufficient funds');
        }
        
        $this->money -= $amount;
        $this->used_money += $amount;
        $this->chitieu += $amount;
        $this->save();
    }
}
