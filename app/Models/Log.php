<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Log extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'username',
        'content',
        'createdate',
        'time'
    ];

    protected $casts = [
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

    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('createdate', [$from, $to]);
    }

    // Methods
    public static function write(string $username, string $content): self
    {
        return static::create([
            'username' => $username,
            'content' => $content,
            'createdate' => now(),
            'time' => now()->timestamp
        ]);
    }

    public static function activity(string $username, string $action, ?string $ip = null, ?string $userAgent = null): self
    {
        $content = "{$action} ";
        if ($userAgent) {
            $content .= "({$userAgent} ";
        }
        if ($ip) {
            $content .= "IP {$ip}";
        }
        if ($userAgent) {
            $content .= ")";
        }

        return static::write($username, trim($content));
    }

    public function getTimeAgo(): string
    {
        return $this->createdate->diffForHumans();
    }
}
