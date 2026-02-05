@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan')

@section('content')
    <div class="animate-fade-in">
        <div style="margin-bottom: 24px;">
            <a href="{{ route('admin.leave.index') }}"
                style="color: var(--secondary); text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px;">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                Kembali ke Daftar
            </a>
        </div>

        @if(session('error'))
            <div class="alert alert-error">
                <i data-lucide="alert-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3 style="font-size: 18px; font-weight: 600;">Detail Pengajuan</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div>
                        <div style="margin-bottom: 20px;">
                            <span
                                style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Nama</span>
                            <span style="font-size: 16px; font-weight: 500;">{{ $leaveRequest->user->display_name }}</span>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <span
                                style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Divisi</span>
                            <span style="font-size: 16px;">{{ $leaveRequest->user->intern->divisi ?? '-' }}</span>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <span
                                style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Jenis</span>
                            <span
                                class="badge {{ $leaveRequest->getTypeBadgeClass() }}">{{ $leaveRequest->getTypeLabel() }}</span>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <span
                                style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Tanggal
                                Izin/Sakit</span>
                            <span
                                style="font-size: 16px; font-weight: 500;">{{ $leaveRequest->date->format('d F Y') }}</span>
                        </div>
                    </div>
                    <div>
                        <div style="margin-bottom: 20px;">
                            <span
                                style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Status</span>
                            <span
                                class="badge {{ $leaveRequest->getStatusBadgeClass() }}">{{ $leaveRequest->getStatusLabel() }}</span>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <span
                                style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Diajukan
                                Pada</span>
                            <span style="font-size: 16px;">{{ $leaveRequest->created_at->format('d F Y, H:i') }}</span>
                        </div>
                        @if($leaveRequest->approved_at)
                            <div style="margin-bottom: 20px;">
                                <span
                                    style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Diproses
                                    Oleh</span>
                                <span style="font-size: 16px;">{{ $leaveRequest->approver->name ?? '-' }}
                                    ({{ $leaveRequest->approved_at->format('d/m/Y H:i') }})</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                    <span
                        style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 8px;">Alasan</span>
                    <p style="font-size: 15px; line-height: 1.6;">{{ $leaveRequest->reason }}</p>
                </div>

                @if($leaveRequest->document_path)
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                        <span style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 8px;">Dokumen
                            Pendukung</span>
                        <a href="{{ route('admin.leave.document', $leaveRequest->id) }}" target="_blank"
                            class="btn btn-outline btn-sm">
                            <i data-lucide="file-text" style="width: 14px; height: 14px;"></i>
                            Lihat Dokumen
                        </a>
                    </div>
                @endif

                @if($leaveRequest->admin_notes)
                    <div style="margin-top: 20px; padding: 16px; background: var(--bg-main); border-radius: 12px;">
                        <span style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 8px;">Catatan
                            Admin</span>
                        <p style="font-size: 15px; line-height: 1.6;">{{ $leaveRequest->admin_notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if($leaveRequest->status === 'pending')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div class="card">
                    <div class="card-header" style="background: rgba(16, 185, 129, 0.1);">
                        <h3 style="font-size: 16px; font-weight: 600; color: var(--success);">Setujui Pengajuan</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.leave.approve', $leaveRequest->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Catatan (Opsional)</label>
                                <textarea name="admin_notes" rows="3" class="form-control"
                                    placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success" style="width: 100%;">
                                <i data-lucide="check" style="width: 16px; height: 16px;"></i>
                                Setujui
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header" style="background: rgba(239, 68, 68, 0.1);">
                        <h3 style="font-size: 16px; font-weight: 600; color: var(--danger);">Tolak Pengajuan</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.leave.reject', $leaveRequest->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Alasan Penolakan <span style="color: var(--danger);">*</span></label>
                                <textarea name="admin_notes" rows="3" class="form-control"
                                    placeholder="Jelaskan alasan penolakan..." required></textarea>
                                @error('admin_notes')
                                    <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-danger" style="width: 100%;">
                                <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        lucide.createIcons();
    </script>
@endpush