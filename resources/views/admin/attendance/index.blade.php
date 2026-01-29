@extends('admin.layouts.app')

@section('title', 'Kehadiran')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Kehadiran Internship</h3>
        </div>
        <div class="card-body">
            <!-- Filter -->
            <form method="GET"
                style="display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label class="form-label">Filter</label>
                    <select name="filter" class="form-control" style="min-width: 150px;">
                        <option value="daily" {{ $filter === 'daily' ? 'selected' : '' }}>Harian</option>
                        <option value="weekly" {{ $filter === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                        <option value="monthly" {{ $filter === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" class="form-control" value="{{ $date }}">
                </div>

                <div>
                    <label class="form-label">Tipe</label>
                    <select name="type" class="form-control" style="min-width: 120px;">
                        <option value="">Semua</option>
                        <option value="masuk" {{ request('type') === 'masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="pulang" {{ request('type') === 'pulang' ? 'selected' : '' }}>Pulang</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Divisi</label>
                    <select name="divisi" class="form-control" style="min-width: 150px;">
                        <option value="">Semua Divisi</option>
                        @foreach($divisiList as $div)
                            <option value="{{ $div }}" {{ request('divisi') == $div ? 'selected' : '' }}>
                                {{ $div }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" style="min-width: 120px;">
                        <option value="">Semua</option>
                        <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-secondary">
                    <i data-lucide="filter" style="width: 16px; height: 16px;"></i>
                    Terapkan
                </button>
            </form>

            <!-- Holiday Notice -->
            @if($holiday && $filter === 'daily')
                <div
                    style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); padding: 16px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; border-left: 4px solid #f59e0b;">
                    <i data-lucide="calendar-off" style="width: 24px; height: 24px; color: #b45309;"></i>
                    <div>
                        <strong style="color: #92400e;">Hari Libur: {{ $holiday->name }}</strong>
                        <p style="margin: 4px 0 0; font-size: 13px; color: #a16207;">
                            {{ $holiday->type_label }} - Absensi yang tercatat di bawah ini adalah tugas khusus/mendadak.
                        </p>
                    </div>
                </div>
            @endif

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Institusi</th>
                            <th>Tipe</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td style="font-family: monospace; font-size: 13px;">
                                    {{ $attendance->checked_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td style="font-weight: 500;">{{ $attendance->user->display_name }}</td>
                                <td>
                                    {{ $attendance->user->intern->divisi ?? '-' }}
                                </td>
                                <td>
                                    {{ $attendance->user->intern->institusi ?? '-' }}
                                </td>
                                <td>
                                    <span class="badge {{ $attendance->type === 'masuk' ? 'badge-success' : 'badge-info' }}">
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px;">
                                    @if($holiday && $filter === 'daily')
                                        <div style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
                                            <i data-lucide="palm-tree" style="width: 48px; height: 48px; color: #10b981;"></i>
                                            <div>
                                                <strong style="color: var(--text-primary); font-size: 16px;">Hari Libur:
                                                    {{ $holiday->name }}</strong>
                                                <p style="margin: 4px 0 0; color: var(--text-secondary); font-size: 13px;">
                                                    Tidak ada kehadiran yang dicatat pada {{ $holiday->type_label }}
                                                </p>
                                            </div>
                                        </div>
                                    @else
                                        <span style="color: var(--text-secondary);">Tidak ada data kehadiran</span>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($attendances->hasPages())
                <div class="pagination">{{ $attendances->appends(request()->query())->links() }}</div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush