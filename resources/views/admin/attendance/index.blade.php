@extends('admin.layouts.app')

@section('title', 'Data Kehadiran')

@section('content')
    <div class="card animate-fade-in">
        <div class="card-header">
            <h3 class="card-title">Rekap Kehadiran</h3>
            <div class="result-count">
                Menampilkan <strong>{{ $attendances->count() }}</strong> dari <strong>{{ $attendances->total() }}</strong>
                data
            </div>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <form method="GET" action="{{ route('admin.attendance.index') }}" class="filter-bar">
                <div class="form-group">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tipe</label>
                    <select name="type" class="form-control">
                        <option value="">Semua</option>
                        <option value="masuk" {{ request('type') === 'masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="pulang" {{ request('type') === 'pulang' ? 'selected' : '' }}>Pulang</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Divisi</label>
                    <select name="divisi" class="form-control">
                        <option value="">Semua Divisi</option>
                        @foreach($divisiList ?? [] as $div)
                            <option value="{{ $div }}" {{ request('divisi') === $div ? 'selected' : '' }}>{{ $div }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua</option>
                        <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat
                        </option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                    Filter
                </button>
                @if(request('date') || request('type') || request('divisi') || request('status'))
                    <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline btn-sm">
                        <i data-lucide="x" style="width: 14px; height: 14px;"></i>
                        Reset
                    </a>
                @endif
            </form>

            @if($holiday)
                <div
                    style="margin-bottom: 24px; padding: 16px 20px; background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%); border: 1px solid #F59E0B; border-radius: var(--radius-md); display: flex; align-items: center; gap: 16px;">
                    <div
                        style="width: 44px; height: 44px; background: #F59E0B; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i data-lucide="calendar-off" style="width: 22px; height: 22px; color: white;"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0 0 2px 0; color: #92400E; font-weight: 600; font-size: 14px;">Hari Libur:
                            {{ $holiday->name }}</h4>
                        <p style="margin: 0; color: #B45309; font-size: 13px;">Tanggal ini adalah hari libur.</p>
                    </div>
                </div>
            @endif

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $index => $attendance)
                            <tr>
                                <td>{{ ($attendances->currentPage() - 1) * $attendances->perPage() + $index + 1 }}</td>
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
                                <td style="font-family: monospace; color: var(--text-secondary);">
                                    {{ $attendance->checked_at->format('H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i data-lucide="scan-line"></i>
                                        </div>
                                        <div class="empty-state-text">Tidak ada data kehadiran</div>
                                        <div class="empty-state-sub">Coba ubah filter untuk melihat data lain</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($attendances->hasPages())
                <div style="margin-top: 20px;">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush