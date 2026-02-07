<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\Intern;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class AttendanceService
{
    /**
     * Check if a given date is a working day (not weekend, not holiday).
     *
     * @param Carbon|string $date
     * @return bool
     */
    public function isWorkingDay($date): bool
    {
        $date = Carbon::parse($date);

        if ($date->isWeekend()) {
            return false;
        }

        if (Holiday::isHoliday($date)) {
            return false;
        }

        return true;
    }

    /**
     * Get attendance summary for a specific intern within a date range.
     *
     * @param int $userId
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    public function getInternAttendanceSummary(int $userId, Carbon $startDate, Carbon $endDate): array
    {
        // 1. Get Attendances (Masuk only)
        $attendances = Attendance::where('user_id', $userId)
            ->whereBetween('checked_at', [$startDate, $endDate])
            ->where('type', 'masuk')
            ->get();

        // 2. Get Approved Leave Requests
        $leaveRequests = LeaveRequest::where('user_id', $userId)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->where('status', 'approved')
            ->get();

        $hadir = $attendances->where('status', 'hadir')->count();
        $terlambat = $attendances->where('status', 'terlambat')->count();
        $izin = $leaveRequests->where('type', 'izin')->count();
        $sakit = $leaveRequests->where('type', 'sakit')->count();

        return [
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'izin' => $izin,
            'sakit' => $sakit,
            // Alpha calculation often requires context (e.g. daily vs period),
            // but we can provide the raw counts here.
        ];
    }

    /**
     * Calculate Alpha for a single day based on "Active" status.
     *
     * @param int $totalActiveInterns
     * @param int $hadir
     * @param int $terlambat
     * @param int $izin
     * @param int $sakit
     * @return int
     */
    public function calculateDailyAlpha(int $totalActiveInterns, int $hadir, int $terlambat, int $izin, int $sakit): int
    {
        if (!$this->isWorkingDay(today())) {
            return 0;
        }

        $alpha = $totalActiveInterns - $hadir - $terlambat - $izin - $sakit;
        return max(0, $alpha);
    }
}
