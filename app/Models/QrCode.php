<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class QrCode extends Model
{
    protected $fillable = [
        'user_id',
        'token',
        'type',
        'expired_at',
        'is_used',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(Attendance::class);
    }

    public function isExpired(): bool
    {
        return $this->expired_at->isPast();
    }

    public function isValid(): bool
    {
        return !$this->is_used && !$this->isExpired();
    }

    public static function generateToken(): string
    {
        return Str::random(64);
    }

    public static function createForUser(int $userId, string $type): self
    {
        return self::create([
            'user_id' => $userId,
            'token' => self::generateToken(),
            'type' => $type,
            'expired_at' => now()->addMinutes(5),
            'is_used' => false,
        ]);
    }
}
