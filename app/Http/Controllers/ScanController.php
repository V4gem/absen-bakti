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
        if ($holiday = \App\Models\Holiday::isHoliday(now())) {
            return response()->json([
                'success' => false,
                'message' => "Ini adalah hari libur ({$holiday->name}), silakan cek tanggal perusahaan atau hubungi administrator.",
            ], 400);
        }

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

        // Determine status
        $status = 'hadir';
        if ($setting && $qrCode->type === 'masuk') {
            if ($setting->isLate()) {
                $status = 'terlambat';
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

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil dicatat!',
            'data' => [
                'type' => $qrCode->type === 'masuk' ? 'Masuk' : 'Pulang',
                'status' => ucfirst($status),
                'time' => now()->format('H:i:s'),
                'date' => now()->format('d F Y'),
                'user' => $userInfo,
            ],
        ]);
    }

    public function history(Request $request)
    {
        $user = $request->user();

        $attendances = Attendance::where('user_id', $user->id)
            ->orderBy('checked_at', 'desc')
            ->paginate(20);

        return view('attendance.history', compact('attendances'));
    }
}
