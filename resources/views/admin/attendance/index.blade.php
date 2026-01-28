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
                                <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                    Tidak ada data kehadiran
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
