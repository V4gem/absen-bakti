<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    protected $fillable = [
        'check_in_start',
        'check_in_end',
        'check_out_start',
        'check_out_end',
        'late_tolerance',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function getActive(): ?self
    {
        return self::where('is_active', true)->first();
    }

    public function isCheckInTime(): bool
    {
        $now = now()->format('H:i:s');
        return $now >= $this->check_in_start && $now <= $this->check_in_end;
    }

    public function isCheckOutTime(): bool
    {
        $now = now()->format('H:i:s');
        return $now >= $this->check_out_start && $now <= $this->check_out_end;
    }

    public function isLate(): bool
    {
        if (!$this->isCheckInTime()) return false;

        $now = now();
        $lateTime = \Carbon\Carbon::parse($this->check_in_start)
            ->addMinutes((int) substr($this->late_tolerance, 3, 2));

        return $now->greaterThan($lateTime);
    }
}
