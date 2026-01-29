<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Intern;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with(['user.intern']);

        // Date filter
        $filter = $request->get('filter', 'daily');
        $date = $request->get('date', today()->format('Y-m-d'));

        // Check if the selected date is a holiday
        $holiday = Holiday::isHoliday($date);

        switch ($filter) {
            case 'daily':
                $query->whereDate('checked_at', $date);
                break;
            case 'weekly':
                $startOfWeek = Carbon::parse($date)->startOfWeek();
                $endOfWeek = Carbon::parse($date)->endOfWeek();
                $query->whereBetween('checked_at', [$startOfWeek, $endOfWeek]);
                break;
            case 'monthly':
                $query->whereMonth('checked_at', Carbon::parse($date)->month)
                    ->whereYear('checked_at', Carbon::parse($date)->year);
                break;
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Divisi filter (was Departemen)
        if ($request->filled('divisi')) {
            $query->whereHas('user.intern', function ($q) use ($request) {
                $q->where('divisi', $request->divisi);
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('checked_at', 'desc')->paginate(20);

        // Get unique divisi for filter
        $divisiList = Intern::whereNotNull('divisi')
            ->distinct()
            ->pluck('divisi')
            ->filter()
            ->values();

        return view('admin.attendance.index', compact('attendances', 'divisiList', 'filter', 'date', 'holiday'));
    }
}
