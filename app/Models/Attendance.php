<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'qr_code_id',
        'type',
        'checked_at',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QrCode::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('checked_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('checked_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('checked_at', now()->month)
            ->whereYear('checked_at', now()->year);
    }

    public function scopeCheckIn($query)
    {
        return $query->where('type', 'masuk');
    }

    public function scopeCheckOut($query)
    {
        return $query->where('type', 'pulang');
    }
}
