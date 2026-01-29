<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = AttendanceSetting::getActive() ?? new AttendanceSetting([
            'check_in_start' => '06:30:00',
            'check_in_end' => '07:30:00',
            'check_out_start' => '14:00:00',
            'check_out_end' => '16:00:00',
            'late_tolerance' => '00:30:00',
            'is_active' => true,
        ]);

        // Convert late_tolerance (HH:MM:SS) to total minutes for the view
        $toleranceParts = explode(':', $setting->late_tolerance);
        $toleranceMinutes = ((int)($toleranceParts[0] ?? 0) * 60) + (int)($toleranceParts[1] ?? 0);

        return view('admin.settings.index', compact('setting', 'toleranceMinutes'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'check_in_start' => 'required|date_format:H:i',
            'check_in_end' => 'required|date_format:H:i|after:check_in_start',
            'check_out_start' => 'required|date_format:H:i',
            'check_out_end' => 'required|date_format:H:i|after:check_out_start',
            'late_tolerance_minutes' => 'required|integer|min:0|max:180',
        ]);

        // Convert minutes to HH:MM:SS format
        $minutes = (int) $validated['late_tolerance_minutes'];
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        $lateTolerance = sprintf('%02d:%02d:00', $hours, $mins);

        $setting = AttendanceSetting::first();

        if ($setting) {
            $setting->update([
                'check_in_start' => $validated['check_in_start'] . ':00',
                'check_in_end' => $validated['check_in_end'] . ':00',
                'check_out_start' => $validated['check_out_start'] . ':00',
                'check_out_end' => $validated['check_out_end'] . ':00',
                'late_tolerance' => $lateTolerance,
            ]);
        } else {
            AttendanceSetting::create([
                'check_in_start' => $validated['check_in_start'] . ':00',
                'check_in_end' => $validated['check_in_end'] . ':00',
                'check_out_start' => $validated['check_out_start'] . ':00',
                'check_out_end' => $validated['check_out_end'] . ':00',
                'late_tolerance' => $lateTolerance,
                'is_active' => true,
            ]);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan waktu absensi berhasil disimpan!');
    }
}
