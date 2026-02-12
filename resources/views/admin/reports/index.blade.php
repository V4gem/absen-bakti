@extends('admin.layouts.app')

@section('title', 'Laporan Kehadiran')

@section('content')
    <div class="card animate-fade-in">
        <div class="card-header">
            <h3 class="card-title">Laporan Kehadiran Internship</h3>
            <a href="{{ route('admin.reports.print', ['type' => $reportType, 'date' => $date, 'divisi' => $divisi]) }}"
                target="_blank" class="btn btn-secondary">
                <i data-lucide="printer" style="width: 16px; height: 16px;"></i>
                Cetak
            </a>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <form method="GET" action="{{ route('admin.reports.index') }}" class="filter-bar">
                <div class="form-group">
                    <label class="form-label">Tipe Laporan</label>
                    <select name="type" class="form-control" onchange="this.form.submit()">
                        <option value="daily" {{ $reportType === 'daily' ? 'selected' : '' }}>Harian</option>
                        <option value="weekly" {{ $reportType === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                        <option value="monthly" {{ $reportType === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                        <option value="yearly" {{ $reportType === 'yearly' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" class="form-control" value="{{ $date }}" onchange="this.form.submit()">
                </div>

                <div class="form-group">
                    <label class="form-label">Divisi</label>
                    <select name="divisi" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua Divisi</option>
                        @foreach ($divisiList as $div)
                            <option value="{{ $div }}" {{ $divisi === $div ? 'selected' : '' }}>
                                {{ $div }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-sm">
                    <i data-lucide="filter" style="width: 14px; height: 14px;"></i>
                    Generate
                </button>
            </form>

            @php
                $isWeekend = \Carbon\Carbon::parse($date)->isWeekend();
            @endphp
            @if($holiday || ($isWeekend && $reportType === 'daily'))
                <div
                    style="margin-bottom: 24px; padding: 16px 20px; background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%); border: 1px solid #F59E0B; border-radius: var(--radius-md); display: flex; align-items: center; gap: 16px;">
                    <div
                        style="width: 44px; height: 44px; background: #F59E0B; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i data-lucide="calendar-off" style="width: 22px; height: 22px; color: white;"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0 0 2px 0; color: #92400E; font-weight: 600; font-size: 14px;">
                            {{ $holiday ? 'Hari Libur: ' . $holiday->name : 'Hari Libur: Akhir Pekan' }}
                        </h4>
                        <p style="margin: 0; color: #B45309; font-size: 13px;">
                            Tanggal ini adalah hari libur. Data absensi tidak tersedia atau dikosongkan.
                        </p>
                    </div>
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="stats-grid" style="margin-bottom: 24px;">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i data-lucide="users"></i>
                    </div>
                    <div class="stat-value">{{ $summary['total'] }}</div>
                    <div class="stat-label">Total Internship</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"
                        style="background: linear-gradient(135deg, var(--success) 0%, #059669 100%); color: white; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.25);">
                        <i data-lucide="check-circle"></i>
                    </div>
                    <div class="stat-value">{{ $summary['hadir'] }}</div>
                    <div class="stat-label">Hadir</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i data-lucide="clock"></i>
                    </div>
                    <div class="stat-value">{{ $summary['terlambat'] }}</div>
                    <div class="stat-label">Terlambat</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"
                        style="background: linear-gradient(135deg, var(--info) 0%, #1d4ed8 100%); color: white; box-shadow: 0 6px 20px rgba(59, 130, 246, 0.25);">
                        <i data-lucide="file-text"></i>
                    </div>
                    <div class="stat-value">{{ $summary['izin'] }}</div>
                    <div class="stat-label">Izin</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"
                        style="background: linear-gradient(135deg, #8B5CF6 0%, #6D28D9 100%); color: white; box-shadow: 0 6px 20px rgba(139, 92, 246, 0.25);">
                        <i data-lucide="thermometer"></i>
                    </div>
                    <div class="stat-value">{{ $summary['sakit'] }}</div>
                    <div class="stat-label">Sakit</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon danger">
                        <i data-lucide="x-circle"></i>
                    </div>
                    <div class="stat-value">{{ $summary['alpha'] }}</div>
                    <div class="stat-label">Alpha</div>
                </div>
            </div>

            <!-- Period Label -->
            <div
                style="margin-bottom: 16px; padding: 12px 16px; background: var(--bg-main); border-radius: var(--radius-sm); font-size: 14px;">
                <strong>Periode:</strong> {{ $periodLabel }}
            </div>

            <!-- Employee Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Institusi</th>
                            <th>Hadir</th>
                            <th>Terlambat</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($interns as $index => $intern)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="font-family: monospace; font-size: 12px;">{{ $intern->nim }}</td>
                                <td style="font-weight: 500;">{{ $intern->nama }}</td>
                                <td>{{ $intern->divisi }}</td>
                                <td>{{ $intern->institusi ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-success">{{ $intern->attendance_summary['hadir'] }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-warning">{{ $intern->attendance_summary['terlambat'] }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $intern->attendance_summary['izin'] }}</span>
                                </td>
                                <td>
                                    <span class="badge"
                                        style="background: #E9D5FF; color: #7C3AED;">{{ $intern->attendance_summary['sakit'] }}</span>
                                </td>
                                <td>
                                    @php
                                        $totalKehadiran = $intern->attendance_summary['hadir'] + $intern->attendance_summary['terlambat'];
                                    @endphp
                                    @if($totalKehadiran > 0)
                                        <span class="badge badge-success">Hadir</span>
                                    @elseif($intern->attendance_summary['izin'] > 0 || $intern->attendance_summary['sakit'] > 0)
                                        <span class="badge badge-info">Izin/Sakit</span>
                                    @elseif(($holiday || \Carbon\Carbon::parse($date)->isWeekend()) && $reportType === 'daily')
                                        <span class="badge" style="background: #FEF3C7; color: #92400E;">
                                            {{ $holiday ? 'Libur: ' . $holiday->name : 'Akhir Pekan' }}
                                        </span>
                                    @else
                                        <span class="badge badge-danger">Alpha</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i data-lucide="file-bar-chart"></i>
                                        </div>
                                        <div class="empty-state-text">Tidak ada data internship</div>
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