<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Intern;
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

        $todayAttendance = [
            'hadir' => $hadirCount,
            'terlambat' => $terlambatCount,
            'izin' => $todayIzin,
            'sakit' => $todaySakit,
            'alpha' => max(0, $totalActive - $hadirCount - $terlambatCount - $todayIzin - $todaySakit),
        ];

        $recentAttendances = Attendance::with('user')
            ->latest('checked_at')
            ->take(10)
            ->get();

        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $weeklyData[] = [
                'date' => $date->format('D'),
                'hadir' => Attendance::whereDate('checked_at', $date)->where('type', 'masuk')->where('status', 'hadir')->count(),
                'terlambat' => Attendance::whereDate('checked_at', $date)->where('type', 'masuk')->where('status', 'terlambat')->count(),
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
