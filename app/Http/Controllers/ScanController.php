<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        return view('admin.scan.index');
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string|size:64'
        ]);

        // Check if today is a holiday
        $holiday = \App\Models\Holiday::isHoliday(now());
        $isHoliday = $holiday !== null;

        $qrCode = QrCode::where('token', $validated['token'])->first();

        // Check if QR code exists
        if (!$qrCode) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid atau tidak ditemukan.',
            ], 404);
        }

        // Check if QR code is expired
        if ($qrCode->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code sudah expired. Silakan generate QR Code baru.',
            ], 400);
        }

        // Check if QR code is already used
        if ($qrCode->is_used) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code sudah digunakan.',
            ], 400);
        }

        // Get attendance settings
        $setting = AttendanceSetting::getActive();

        // On holidays: allow attendance anytime, never mark as late (special assignment mode)
        // On normal days: check time restrictions and late status
        if ($isHoliday) {
            // Holiday: no time restrictions, always "hadir" (not late)
            $status = 'hadir';
        } else {
            // Normal day: check time restrictions
            if ($setting && $qrCode->type === 'masuk') {
                // Check if within check-in time
                if (!$setting->isCheckInTime()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Belum waktunya absen masuk. Jam absen masuk: ' .
                            substr($setting->check_in_start, 0, 5) . ' - ' .
                            substr($setting->check_in_end, 0, 5),
                    ], 400);
                }
                $status = $setting->isLate() ? 'terlambat' : 'hadir';
            } elseif ($setting && $qrCode->type === 'pulang') {
                // Check if within check-out time
                if (!$setting->isCheckOutTime()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Belum waktunya absen pulang. Jam absen pulang mulai: ' .
                            substr($setting->check_out_start, 0, 5),
                    ], 400);
                }
                $status = 'hadir';
            } else {
                $status = 'hadir';
            }
        }

        // Create attendance record
        $attendance = Attendance::create([
            'user_id' => $qrCode->user_id,
            'qr_code_id' => $qrCode->id,
            'type' => $qrCode->type,
            'checked_at' => now(),
            'status' => $status,
        ]);

        // Mark QR code as used
        $qrCode->update(['is_used' => true]);

        // Get user info
        $user = $qrCode->user;
        $userInfo = [];

        if ($user->isIntern() && $user->intern) {
            $userInfo = [
                'nama' => $user->intern->nama,
                'nim' => $user->intern->nim,
                'divisi' => $user->intern->divisi,
                'institusi' => $user->intern->institusi ?? '-',
                'role' => 'Internship',
            ];
        } else {
            $userInfo = [
                'nama' => $user->name,
                'role' => 'Admin/User',
            ];
        }

        $responseData = [
            'type' => $qrCode->type === 'masuk' ? 'Masuk' : 'Pulang',
            'status' => ucfirst($status),
            'time' => now()->format('H:i:s'),
            'date' => now()->format('d F Y'),
            'user' => $userInfo,
        ];

        // Add holiday note if applicable
        if ($isHoliday) {
            $responseData['note'] = 'Absensi di hari libur (' . $holiday->name . ')';
        }

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil dicatat!',
            'data' => $responseData,
        ]);
    }

    public function history(Request $request)
    {
        $user = $request->user();

        $attendances = Attendance::where('user_id', $user->id)
            ->orderBy('checked_at', 'desc')
            ->paginate(20, ['*'], 'attendances_page');

        $leaveRequests = \App\Models\LeaveRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20, ['*'], 'leaves_page');

        return view('attendance.history', compact('attendances', 'leaveRequests'));
    }
}
