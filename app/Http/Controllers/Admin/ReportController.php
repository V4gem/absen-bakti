<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Intern;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->get('type', 'daily');
        $date = $request->get('date', today()->format('Y-m-d'));
        $divisi = $request->get('divisi');

        $dateCarbon = Carbon::parse($date);

        // Check if selected date is a holiday
        $holiday = Holiday::isHoliday($date);

        switch ($reportType) {
            case 'daily':
                $startDate = $dateCarbon->copy()->startOfDay();
                $endDate = $dateCarbon->copy()->endOfDay();
                $periodLabel = $dateCarbon->format('d F Y');
                break;
            case 'weekly':
                $startDate = $dateCarbon->copy()->startOfWeek();
                $endDate = $dateCarbon->copy()->endOfWeek();
                $periodLabel = $startDate->format('d M') . ' - ' . $endDate->format('d M Y');
                break;
            case 'monthly':
                $startDate = $dateCarbon->copy()->startOfMonth();
                $endDate = $dateCarbon->copy()->endOfMonth();
                $periodLabel = $dateCarbon->format('F Y');
                break;
            case 'yearly':
                $startDate = $dateCarbon->copy()->startOfYear();
                $endDate = $dateCarbon->copy()->endOfYear();
                $periodLabel = 'Tahun ' . $dateCarbon->format('Y');
                break;
            default:
                $startDate = $dateCarbon->copy()->startOfDay();
                $endDate = $dateCarbon->copy()->endOfDay();
                $periodLabel = $dateCarbon->format('d F Y');
        }

        // Get interns with their attendance
        $internQuery = Intern::where('status', 'aktif');

        if ($divisi) {
            $internQuery->where('divisi', $divisi);
        }

        $interns = $internQuery->get()->map(function ($intern) use ($startDate, $endDate) {
            $attendances = Attendance::where('user_id', $intern->user_id)
                ->whereBetween('checked_at', [$startDate, $endDate])
                ->where('type', 'masuk')
                ->get();

            // Get leave requests from LeaveRequest table
            $leaveRequests = LeaveRequest::where('user_id', $intern->user_id)
                ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                ->where('status', 'approved')
                ->get();

            $intern->attendance_summary = [
                'hadir' => $attendances->where('status', 'hadir')->count(),
                'terlambat' => $attendances->where('status', 'terlambat')->count(),
                'izin' => $leaveRequests->where('type', 'izin')->count(),
                'sakit' => $leaveRequests->where('type', 'sakit')->count(),
            ];

            return $intern;
        });

        // Get unique divisi for filter
        $divisiList = Intern::whereNotNull('divisi')
            ->distinct()
            ->pluck('divisi')
            ->filter()
            ->values();

        // Summary
        $summary = [
            'total' => $interns->count(),
            'hadir' => $interns->sum(fn($e) => $e->attendance_summary['hadir']),
            'terlambat' => $interns->sum(fn($e) => $e->attendance_summary['terlambat']),
            'izin' => $interns->sum(fn($e) => $e->attendance_summary['izin']),
            'sakit' => $interns->sum(fn($e) => $e->attendance_summary['sakit']),
            'alpha' => $interns->filter(
                fn($e) =>
                $e->attendance_summary['hadir'] == 0 &&
                    $e->attendance_summary['terlambat'] == 0 &&
                    $e->attendance_summary['izin'] == 0 &&
                    $e->attendance_summary['sakit'] == 0
            )->count(),
        ];

        return view('admin.reports.index', compact(
            'interns',
            'divisiList',
            'reportType',
            'date',
            'periodLabel',
            'summary',
            'divisi',
            'holiday'
        ));
    }

    public function print(Request $request)
    {
        $reportType = $request->get('type', 'daily');
        $date = $request->get('date', today()->format('Y-m-d'));
        $divisi = $request->get('divisi');

        $dateCarbon = Carbon::parse($date);

        // Check if selected date is a holiday
        $holiday = Holiday::isHoliday($date);

        switch ($reportType) {
            case 'daily':
                $startDate = $dateCarbon->copy()->startOfDay();
                $endDate = $dateCarbon->copy()->endOfDay();
                $periodLabel = $dateCarbon->format('d F Y');
                break;
            case 'weekly':
                $startDate = $dateCarbon->copy()->startOfWeek();
                $endDate = $dateCarbon->copy()->endOfWeek();
                $periodLabel = $startDate->format('d M') . ' - ' . $endDate->format('d M Y');
                break;
            case 'monthly':
                $startDate = $dateCarbon->copy()->startOfMonth();
                $endDate = $dateCarbon->copy()->endOfMonth();
                $periodLabel = $dateCarbon->format('F Y');
                break;
            case 'yearly':
                $startDate = $dateCarbon->copy()->startOfYear();
                $endDate = $dateCarbon->copy()->endOfYear();
                $periodLabel = 'Tahun ' . $dateCarbon->format('Y');
                break;
            default:
                $startDate = $dateCarbon->copy()->startOfDay();
                $endDate = $dateCarbon->copy()->endOfDay();
                $periodLabel = $dateCarbon->format('d F Y');
        }

        $internQuery = Intern::where('status', 'aktif');

        if ($divisi) {
            $internQuery->where('divisi', $divisi);
        }

        $interns = $internQuery->get()->map(function ($intern) use ($startDate, $endDate) {
            $attendances = Attendance::where('user_id', $intern->user_id)
                ->whereBetween('checked_at', [$startDate, $endDate])
                ->where('type', 'masuk')
                ->get();

            // Get leave requests from LeaveRequest table
            $leaveRequests = LeaveRequest::where('user_id', $intern->user_id)
                ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                ->where('status', 'approved')
                ->get();

            $intern->attendance_summary = [
                'hadir' => $attendances->where('status', 'hadir')->count(),
                'terlambat' => $attendances->where('status', 'terlambat')->count(),
                'izin' => $leaveRequests->where('type', 'izin')->count(),
                'sakit' => $leaveRequests->where('type', 'sakit')->count(),
            ];

            return $intern;
        });

        // Summary
        $summary = [
            'total' => $interns->count(),
            'hadir' => $interns->sum(fn($e) => $e->attendance_summary['hadir']),
            'terlambat' => $interns->sum(fn($e) => $e->attendance_summary['terlambat']),
            'izin' => $interns->sum(fn($e) => $e->attendance_summary['izin']),
            'sakit' => $interns->sum(fn($e) => $e->attendance_summary['sakit']),
            'alpha' => $interns->filter(
                fn($e) =>
                $e->attendance_summary['hadir'] == 0 &&
                    $e->attendance_summary['terlambat'] == 0 &&
                    $e->attendance_summary['izin'] == 0 &&
                    $e->attendance_summary['sakit'] == 0
            )->count(),
        ];

        return view('admin.reports.print', compact('interns', 'reportType', 'periodLabel', 'summary', 'divisi', 'holiday'));
    }
}
