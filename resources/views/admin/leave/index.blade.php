@extends('admin.layouts.app')

@section('title', 'Pengajuan Izin/Sakit')

@section('content')
    <div class="animate-fade-in">
        <div class="card-header"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h2 style="font-size: 20px; font-weight: 700;">Pengajuan Izin/Sakit</h2>
                @if($pendingCount > 0)
                    <p style="color: var(--warning); font-size: 14px; margin-top: 4px;">{{ $pendingCount }} pengajuan menunggu
                        persetujuan</p>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i data-lucide="check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i data-lucide="alert-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header" style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
                <form method="GET" style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <select name="status" onchange="this.form.submit()" class="form-control" style="width: auto;">
                        <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <select name="type" onchange="this.form.submit()" class="form-control" style="width: auto;">
                        <option value="all" {{ request('type') === 'all' ? 'selected' : '' }}>Semua Jenis</option>
                        <option value="izin" {{ request('type') === 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('type') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>
                </form>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Tanggal</th>
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Diajukan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaveRequests as $request)
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;">{{ $request->user->display_name }}</div>
                                        <div style="font-size: 12px; color: var(--text-muted);">
                                            {{ $request->user->intern->divisi ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <span
                                            class="badge {{ $request->getTypeBadgeClass() }}">{{ $request->getTypeLabel() }}</span>
                                    </td>
                                    <td>{{ $request->date->format('d M Y') }}</td>
                                    <td
                                        style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ Str::limit($request->reason, 50) }}
                                    </td>
                                    <td>
                                        <span
                                            class="badge {{ $request->getStatusBadgeClass() }}">{{ $request->getStatusLabel() }}</span>
                                    </td>
                                    <td style="color: var(--text-secondary); font-size: 13px;">
                                        {{ $request->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.leave.show', $request->id) }}" class="btn btn-sm btn-outline">
                                            <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                        Belum ada pengajuan izin/sakit
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div style="margin-top: 24px;">
            {{ $leaveRequests->withQueryString()->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        lucide.createIcons();
    </script>
@endpush