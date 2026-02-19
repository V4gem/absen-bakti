<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Intern;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_interns' => Intern::count(),
            'active_interns' => Intern::where('status', 'aktif')->count(),
            'finished_interns' => Intern::where('status', 'selesai')->count(),
            'inactive_interns' => Intern::where('status', 'nonaktif')->count(),
        ];

        $totalActive = Intern::where('status', 'aktif')->count();

        // Count approved leave requests for today
        $todayIzin = LeaveRequest::whereDate('date', today())
            ->where('status', 'approved')
            ->where('type', 'izin')
            ->count();
        $todaySakit = LeaveRequest::whereDate('date', today())
            ->where('status', 'approved')
            ->where('type', 'sakit')
            ->count();

        // Count attendance from Attendance table
        $hadirCount = Attendance::today()->checkIn()->where('status', 'hadir')->count();
        $terlambatCount = Attendance::today()->checkIn()->where('status', 'terlambat')->count();

        // Calculate Alpha using Service logic (centralized)
        // We can instantiate service directly or inject it. Since strict refactor without changing signature text might be tricky,
        // but for now let's use the service class logic.
        // Ideally we should use dependency injection in the constructor or method.
        // But to minimize changes, let's just use the logic or static helper?
        // Service is an instance class.

        $attendanceService = new \App\Services\AttendanceService();
        $isWorkingDay = $attendanceService->isWorkingDay(today());

        $todayAttendance = [
            'hadir' => $hadirCount,
            'terlambat' => $terlambatCount,
            'izin' => $todayIzin,
            'sakit' => $todaySakit,
            'alpha' => $isWorkingDay ? max(0, $totalActive - $hadirCount - $terlambatCount - $todayIzin - $todaySakit) : 0,
        ];

        $recentAttendances = Attendance::with('user')
            ->latest('checked_at')
            ->take(10)
            ->get();

            // PREVIOUS CODE
        // $weeklyData = [];
        // for ($i = 6; $i >= 0; $i--) {
        //     $date = now()->subDays($i);
        //     $hadir = Attendance::whereDate('checked_at', $date)->where('type', 'masuk')->where('status', 'hadir')->count();
        //     $terlambat = Attendance::whereDate('checked_at', $date)->where('type', 'masuk')->where('status', 'terlambat')->count();
        //     $izin = LeaveRequest::whereDate('date', $date)->where('status', 'approved')->where('type', 'izin')->count();
        //     $sakit = LeaveRequest::whereDate('date', $date)->where('status', 'approved')->where('type', 'sakit')->count();

        //     $alpha = 0;
        //     if ($attendanceService->isWorkingDay($date)) {
        //         $alpha = max(0, $totalActive - $hadir - $terlambat - $izin - $sakit);
        //     }

        //     $currentDate = $date->format('D');
        //     $weeklyData[] = [
        //         'date' => $currentDate,
        //         'day_name' => $date->format('D'),
        //         'hadir' => $hadir,
        //         'terlambat' => $terlambat,
        //         'alpha' => $alpha,
        //     ];
        // }

        $weeklyData = [];
        
        $startDate = now()->startOfWeek(); 

        for ($i = 0; $i < 7; $i++) {
            
            $date = $startDate->copy()->addDays($i);

            $hadir = Attendance::whereDate('checked_at', $date)->where('type', 'masuk')->where('status', 'hadir')->count();
            $terlambat = Attendance::whereDate('checked_at', $date)->where('type', 'masuk')->where('status', 'terlambat')->count();
            $izin = LeaveRequest::whereDate('date', $date)->where('status', 'approved')->where('type', 'izin')->count();
            $sakit = LeaveRequest::whereDate('date', $date)->where('status', 'approved')->where('type', 'sakit')->count();

            $alpha = 0;
            if ($attendanceService->isWorkingDay($date)) {
                $alpha = max(0, $totalActive - $hadir - $terlambat - $izin - $sakit);
            }
            
            if ($date->isFuture()) {
                $alpha = 0;
            }

            $currentDate = $date->format('D');
            
            $weeklyData[] = [
                'date' => $currentDate,
                'day_name' => $date->format('D'),
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'alpha' => $alpha,
            ];
        }


        // Pending leave requests for notification
        $pendingLeaveRequests = LeaveRequest::pending()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();
        $pendingLeaveCount = LeaveRequest::pending()->count();

        return view('admin.dashboard', compact('stats', 'todayAttendance', 'recentAttendances', 'weeklyData', 'pendingLeaveRequests', 'pendingLeaveCount'));
    }
}
