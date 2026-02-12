@extends('admin.layouts.app')

@section('title', 'Pengajuan Izin/Sakit')

@section('content')
    <div class="card animate-fade-in">
        <div class="card-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <h3 class="card-title">Pengajuan Izin/Sakit</h3>
                @if($pendingCount > 0)
                    <span class="badge badge-danger" style="font-size: 12px;">{{ $pendingCount }} Pending</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <form method="GET" action="{{ route('admin.leave.index') }}" class="filter-bar">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tipe</label>
                    <select name="type" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua Tipe</option>
                        <option value="izin" {{ request('type') === 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('type') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>
                </div>
                @if(request('status') || request('type'))
                    <a href="{{ route('admin.leave.index') }}" class="btn btn-outline btn-sm">
                        <i data-lucide="x" style="width: 14px; height: 14px;"></i>
                        Reset
                    </a>
                @endif
            </form>

            <div class="result-count">
                Menampilkan <strong>{{ $leaveRequests->count() }}</strong> dari <strong>{{ $leaveRequests->total() }}</strong> pengajuan
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tipe</th>
                            <th>Tanggal</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th>Diajukan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaveRequests as $leave)
                            <tr>
                                <td style="font-weight: 500;">{{ $leave->user->display_name }}</td>
                                <td>
                                    <span class="badge {{ $leave->getTypeBadgeClass() }}">
                                        {{ $leave->getTypeLabel() }}
                                    </span>
                                </td>
                                <td style="color: var(--text-secondary);">{{ $leave->date->format('d M Y') }}</td>
                                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ Str::limit($leave->reason, 40) }}
                                </td>
                                <td>
                                    <span class="badge {{ $leave->getStatusBadgeClass() }}">
                                        {{ $leave->getStatusLabel() }}
                                    </span>
                                </td>
                                <td style="font-size: 12px; color: var(--text-muted);">{{ $leave->created_at->diffForHumans() }}</td>
                                <td>
                                    <a href="{{ route('admin.leave.show', $leave->id) }}" class="btn btn-outline btn-sm">
                                        <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i data-lucide="file-clock"></i>
                                        </div>
                                        <div class="empty-state-text">Tidak ada pengajuan</div>
                                        <div class="empty-state-sub">Belum ada pengajuan izin/sakit yang sesuai filter</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($leaveRequests->hasPages())
                <div style="margin-top: 20px;">
                    {{ $leaveRequests->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush
