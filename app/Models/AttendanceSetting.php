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
        // Checkout allowed from check_out_start until midnight (23:59:59)
        // This accommodates overtime/lembur scenarios
        return $now >= $this->check_out_start;
    }

    public function isLate(): bool
    {
        // If not in check-in time window, don't mark as late
        if (!$this->isCheckInTime()) return false;

        $now = now();

        // Parse late_tolerance as HH:MM:SS format (e.g., "00:30:00" = 30 minutes)
        // late_tolerance represents how many minutes after check_in_start is considered late
        $toleranceParts = explode(':', $this->late_tolerance);
        $toleranceMinutes = 0;

        if (count($toleranceParts) >= 2) {
            $hours = (int) $toleranceParts[0];
            $minutes = (int) $toleranceParts[1];
            $toleranceMinutes = ($hours * 60) + $minutes;
        }

        // Calculate late threshold: check_in_start + tolerance
        $checkInStart = \Carbon\Carbon::parse($this->check_in_start);
        $lateThreshold = $checkInStart->copy()->addMinutes($toleranceMinutes);

        return $now->greaterThan($lateThreshold);
    }
}
