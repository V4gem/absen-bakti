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
            'late_tolerance' => '00:15:00',
            'is_active' => true,
        ]);

        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'check_in_start' => 'required|date_format:H:i',
            'check_in_end' => 'required|date_format:H:i|after:check_in_start',
            'check_out_start' => 'required|date_format:H:i',
            'check_out_end' => 'required|date_format:H:i|after:check_out_start',
            'late_tolerance' => 'required|date_format:H:i',
        ]);

        $setting = AttendanceSetting::first();

        if ($setting) {
            $setting->update([
                'check_in_start' => $validated['check_in_start'] . ':00',
                'check_in_end' => $validated['check_in_end'] . ':00',
                'check_out_start' => $validated['check_out_start'] . ':00',
                'check_out_end' => $validated['check_out_end'] . ':00',
                'late_tolerance' => $validated['late_tolerance'] . ':00',
            ]);
        } else {
            AttendanceSetting::create([
                'check_in_start' => $validated['check_in_start'] . ':00',
                'check_in_end' => $validated['check_in_end'] . ':00',
                'check_out_start' => $validated['check_out_start'] . ':00',
                'check_out_end' => $validated['check_out_end'] . ':00',
                'late_tolerance' => $validated['late_tolerance'] . ':00',
                'is_active' => true,
            ]);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan waktu absensi berhasil disimpan!');
    }
}
