<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InternController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\LeaveRequestController as AdminLeaveRequestController;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        // User/Intern redirect to generate page (scan moved to admin)
        return redirect()->route('attendance.generate');
    }
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // Leave requests for interns
    Route::get('/leave', [LeaveRequestController::class, 'index'])->name('leave.index');
    Route::get('/leave/create', [LeaveRequestController::class, 'create'])->name('leave.create');
    Route::post('/leave', [LeaveRequestController::class, 'store'])->name('leave.store');
});

// Attendance routes (for interns - no scan, only generate and history)
Route::middleware(['auth'])->prefix('attendance')->name('attendance.')->group(function () {
    Route::get('/generate', [QrCodeController::class, 'generate'])->name('generate');
    Route::post('/qr/refresh', [QrCodeController::class, 'refresh'])->name('qr.refresh');
    Route::get('/history', [ScanController::class, 'history'])->name('history');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Intern management
    Route::resource('interns', InternController::class)->except(['show']);

    // Scan QR (moved from user to admin)
    Route::get('/scan', [ScanController::class, 'index'])->name('scan');
    Route::post('/scan/process', [ScanController::class, 'process'])->name('scan.process');

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');

    // Holidays
    Route::resource('holidays', HolidayController::class)->except(['show']);

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Leave requests management
    Route::get('/leave-requests', [AdminLeaveRequestController::class, 'index'])->name('leave.index');
    Route::get('/leave-requests/{id}', [AdminLeaveRequestController::class, 'show'])->name('leave.show');
    Route::get('/leave-requests/{id}/document', [AdminLeaveRequestController::class, 'downloadDocument'])->name('leave.document');
    Route::post('/leave-requests/{id}/approve', [AdminLeaveRequestController::class, 'approve'])->name('leave.approve');
    Route::post('/leave-requests/{id}/reject', [AdminLeaveRequestController::class, 'reject'])->name('leave.reject');
});

require __DIR__ . '/auth.php';
