@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card animate-fade-in delay-1">
            <div class="stat-icon primary">
                <i data-lucide="users"></i>
            </div>
            <div class="stat-value">{{ $stats['total_interns'] }}</div>
            <div class="stat-label">Total Internship</div>
        </div>

        <div class="stat-card animate-fade-in delay-2">
            <div class="stat-icon secondary">
                <i data-lucide="user-check"></i>
            </div>
            <div class="stat-value">{{ $stats['active_interns'] }}</div>
            <div class="stat-label">Magang Aktif</div>
        </div>

        <div class="stat-card animate-fade-in delay-3">
            <div class="stat-icon warning">
                <i data-lucide="check-circle"></i>
            </div>
            <div class="stat-value">{{ $stats['finished_interns'] }}</div>
            <div class="stat-label">Sudah Selesai</div>
        </div>

        <div class="stat-card animate-fade-in delay-4">
            <div class="stat-icon danger">
                <i data-lucide="user-x"></i>
            </div>
            <div class="stat-value">{{ $stats['inactive_interns'] }}</div>
            <div class="stat-label">Non-Aktif</div>
        </div>
    </div>

    <!-- Today's Attendance Summary -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; margin-bottom: 32px;">
        <div class="card animate-fade-in">
            <div class="card-header">
                <h3 class="card-title">Kehadiran Hari Ini</h3>
                <span style="font-size: 14px; color: var(--text-secondary);">
                    {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd | D MMMM Y') }}
                </span>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; text-align: center;">
                    <div>
                        <div style="font-size: 28px; font-weight: 800; color: var(--success);">
                            {{ $todayAttendance['hadir'] }}
                        </div>
                        <div style="font-size: 12px; color: var(--text-secondary);">Hadir</div>
                    </div>
                    <div>
                        <div style="font-size: 28px; font-weight: 800; color: var(--accent);">
                            {{ $todayAttendance['terlambat'] }}
                        </div>
                        <div style="font-size: 12px; color: var(--text-secondary);">Terlambat</div>
                    </div>
                    <div>
                        <div style="font-size: 28px; font-weight: 800; color: var(--info);">{{ $todayAttendance['izin'] }}
                        </div>
                        <div style="font-size: 12px; color: var(--text-secondary);">Izin</div>
                    </div>
                    <div>
                        <div style="font-size: 28px; font-weight: 800; color: #8B5CF6;">{{ $todayAttendance['sakit'] }}
                        </div>
                        <div style="font-size: 12px; color: var(--text-secondary);">Sakit</div>
                    </div>
                    <div>
                        <div style="font-size: 28px; font-weight: 800; color: var(--danger);">
                            {{ $todayAttendance['alpha'] }}
                        </div>
                        <div style="font-size: 12px; color: var(--text-secondary);">Alpha</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card animate-fade-in">
            <div class="card-header">
                <h3 class="card-title">Statistik Mingguan</h3>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    @foreach($weeklyData as $day)
                        <div class="chart-bar-group">
                            <div class="chart-bars">
                                <div class="chart-bar hadir"
                                    style="height: {{ $day['hadir'] > 0 ? min(max(($day['hadir'] / max($stats['active_interns'], 1)) * 100, 8), 100) : 2 }}%;">
                                </div>
                                <div class="chart-bar terlambat"
                                    style="height: {{ $day['terlambat'] > 0 ? min(max(($day['terlambat'] / max($stats['active_interns'], 1)) * 100, 8), 100) : 2 }}%;">
                                </div>
                                <div class="chart-bar"
                                    style="background: var(--danger); height: {{ $day['alpha'] > 0 ? min(max(($day['alpha'] / max($stats['active_interns'], 1)) * 100, 8), 100) : 2 }}%; border-radius: 4px 4px 0 0;">
                                </div>
                            </div>
                            <span class="chart-label">{{ $day['date'] }}</span>
                        </div>
                    @endforeach
                </div>
                <div style="display: flex; justify-content: center; gap: 24px; margin-top: 16px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 12px; height: 12px; background: var(--primary); border-radius: 3px;"></div>
                        <span style="font-size: 12px; color: var(--text-secondary);">Hadir</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 12px; height: 12px; background: var(--accent); border-radius: 3px;"></div>
                        <span style="font-size: 12px; color: var(--text-secondary);">Terlambat</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 12px; height: 12px; background: var(--danger); border-radius: 3px;"></div>
                        <span style="font-size: 12px; color: var(--text-secondary);">Alpha</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Leave Requests Notification -->
    @if($pendingLeaveCount > 0)
        <div class="card animate-fade-in" style="margin-bottom: 32px; border-left: 4px solid var(--accent);">
            <div class="card-header">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="background: rgba(198, 34, 41, 0.15); padding: 10px; border-radius: 10px;">
                        <i data-lucide="bell-ring" style="width: 20px; height: 20px; color: var(--accent);"></i>
                    </div>
                    <div>
                        <h3 class="card-title" style="margin: 0;">Pengajuan Izin Menunggu</h3>
                        <span style="font-size: 13px; color: var(--text-secondary);">{{ $pendingLeaveCount }} pengajuan perlu
                            ditinjau</span>
                    </div>
                </div>
                <a href="{{ route('admin.leave.index') }}" class="btn btn-primary btn-sm">
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                    Lihat Semua
                </a>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Tipe</th>
                                <th>Tanggal</th>
                                <th>Alasan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingLeaveRequests as $leave)
                                <tr>
                                    <td style="font-weight: 500;">{{ $leave->user->display_name }}</td>
                                    <td>
                                        <span class="badge {{ $leave->type === 'sakit' ? 'badge-warning' : 'badge-info' }}">
                                            {{ $leave->getTypeLabel() }}
                                        </span>
                                    </td>
                                    <td style="color: var(--text-secondary);">{{ $leave->date->format('d M Y') }}</td>
                                    <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ Str::limit($leave->reason, 40) }}
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.leave.show', $leave->id) }}" class="btn btn-outline btn-sm">
                                            Tinjau
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Recent Attendance -->
    <div class="card animate-fade-in">
        <div class="card-header">
            <h3 class="card-title">Aktivitas Absensi Terbaru</h3>
            <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline btn-sm">
                Lihat Semua
                <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
            </a>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAttendances as $attendance)
                            <tr>
                                <td style="font-weight: 500;">{{ $attendance->user->display_name }}</td>
                                <td>{{ $attendance->user->intern->divisi ?? '-' }}</td>
                                <td style="color: var(--text-secondary);">{{ $attendance->checked_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge badge-info">
                                        {{ $attendance->type === 'masuk' ? 'Masuk' : 'Pulang' }}
                                    </span>
                                </td>
                                <td>
                                    @if($attendance->status === 'hadir')
                                        <span class="badge badge-success">Hadir</span>
                                    @elseif($attendance->status === 'terlambat')
                                        <span class="badge badge-warning">Terlambat</span>
                                    @else
                                        <span class="badge badge-danger">{{ ucfirst($attendance->status) }}</span>
                                    @endif
                                </td>
                                <td style="color: var(--text-secondary);">{{ $attendance->checked_at->format('H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i data-lucide="scan-line"></i>
                                        </div>
                                        <div class="empty-state-text">Belum ada data absensi hari ini</div>
                                        <div class="empty-state-sub">Data akan muncul setelah ada yang melakukan absensi</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        lucide.createIcons();
    </script>
@endpush