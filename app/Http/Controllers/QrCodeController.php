<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;

class QrCodeController extends Controller
{
    public function generate(Request $request)
    {
        $user = $request->user();
        $type = $request->get('type', 'masuk');

        // Check if there's already a valid QR code
        $existingQr = QrCode::where('user_id', $user->id)
            ->where('type', $type)
            ->where('is_used', false)
            ->where('expired_at', '>', now()->addSeconds(60)) // Ensure at least 60s remaining
            ->orderBy('expired_at', 'desc')
            ->first();

        if ($existingQr) {
            $qrCode = $existingQr;
        } else {
            $qrCode = QrCode::createForUser($user->id, $type);
        }

        // Generate QR code image
        $qrImage = QrCodeGenerator::format('svg')
            ->size(300)
            ->margin(2)
            ->generate($qrCode->token);

        // Calculate remaining seconds explicitly using timestamps to avoid Carbon ambiguity
        $remainingSeconds = max(0, $qrCode->expired_at->timestamp - now()->timestamp);

        return view('attendance.generate', compact('qrCode', 'qrImage', 'type', 'remainingSeconds'));
    }

    public function refresh(Request $request)
    {
        try {
            $user = $request->user();
            $type = $request->input('type', 'masuk');

            // Create new QR code
            $qrCode = QrCode::createForUser($user->id, $type);

            // Generate QR code image and convert to string
            $qrImage = QrCodeGenerator::format('svg')
                ->size(300)
                ->margin(2)
                ->generate($qrCode->token);

            // Ensure it's a string
            $qrImageString = (string) $qrImage;

            return response()->json([
                'success' => true,
                'qr_image' => $qrImageString,
                'token' => $qrCode->token,
                'expired_at' => $qrCode->expired_at->toIso8601String(),
                'remaining_seconds' => 300, // 5 minutes
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('QR Refresh Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate QR Code: ' . $e->getMessage(),
            ], 500);
        }
    }
}
