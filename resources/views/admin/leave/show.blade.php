@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan')

@section('content')
    <div class="animate-fade-in">
        <div style="margin-bottom: 24px;">
            <a href="{{ route('admin.leave.index') }}"
                style="color: var(--primary); text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500;">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                Kembali ke Daftar
            </a>
        </div>

        @if(session('error'))
            <div class="alert alert-error">
                <i data-lucide="alert-circle" style="width: 18px; height: 18px;"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3 class="card-title">Detail Pengajuan</h3>
                <span class="badge {{ $leaveRequest->getStatusBadgeClass() }}" style="font-size: 13px; padding: 6px 14px;">
                    {{ $leaveRequest->getStatusLabel() }}
                </span>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div>
                        <div class="detail-field">
                            <span class="detail-label">Nama</span>
                            <span class="detail-value">{{ $leaveRequest->user->display_name }}</span>
                        </div>
                        <div class="detail-field">
                            <span class="detail-label">Divisi</span>
                            <span class="detail-value">{{ $leaveRequest->user->intern->divisi ?? '-' }}</span>
                        </div>
                        <div class="detail-field">
                            <span class="detail-label">Jenis</span>
                            <span
                                class="badge {{ $leaveRequest->getTypeBadgeClass() }}">{{ $leaveRequest->getTypeLabel() }}</span>
                        </div>
                        <div class="detail-field">
                            <span class="detail-label">Tanggal Izin/Sakit</span>
                            <span class="detail-value">{{ $leaveRequest->date->format('d F Y') }}</span>
                        </div>
                    </div>
                    <div>
                        <div class="detail-field">
                            <span class="detail-label">Status</span>
                            <span
                                class="badge {{ $leaveRequest->getStatusBadgeClass() }}">{{ $leaveRequest->getStatusLabel() }}</span>
                        </div>
                        <div class="detail-field">
                            <span class="detail-label">Diajukan Pada</span>
                            <span class="detail-value">{{ $leaveRequest->created_at->format('d F Y, H:i') }}</span>
                        </div>
                        @if($leaveRequest->approved_at)
                            <div class="detail-field">
                                <span class="detail-label">Diproses Oleh</span>
                                <span class="detail-value">{{ $leaveRequest->approver->name ?? '-' }}
                                    ({{ $leaveRequest->approved_at->format('d/m/Y H:i') }})</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                    <div class="detail-field">
                        <span class="detail-label">Alasan</span>
                        <p style="font-size: 15px; line-height: 1.6; margin: 0;">{{ $leaveRequest->reason }}</p>
                    </div>
                </div>

                @if($leaveRequest->document_path)
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                        <div class="detail-field">
                            <span class="detail-label">Dokumen Pendukung</span>
                            <a href="{{ route('admin.leave.document', $leaveRequest->id) }}" target="_blank"
                                class="btn btn-outline btn-sm" style="margin-top: 4px;">
                                <i data-lucide="file-text" style="width: 14px; height: 14px;"></i>
                                Lihat Dokumen
                            </a>
                        </div>
                    </div>
                @endif

                @if($leaveRequest->admin_notes)
                    <div style="margin-top: 20px; padding: 16px; background: var(--bg-main); border-radius: var(--radius-md);">
                        <div class="detail-field" style="margin-bottom: 0;">
                            <span class="detail-label">Catatan Admin</span>
                            <p style="font-size: 15px; line-height: 1.6; margin: 0;">{{ $leaveRequest->admin_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($leaveRequest->status === 'pending')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div class="card">
                    <div class="card-header" style="background: rgba(16, 185, 129, 0.06);">
                        <h3
                            style="font-size: 16px; font-weight: 600; color: var(--success); display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                            Setujui Pengajuan
                        </h3>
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
                    <div class="card-header" style="background: rgba(198, 34, 41, 0.06);">
                        <h3
                            style="font-size: 16px; font-weight: 600; color: var(--danger); display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="x-circle" style="width: 18px; height: 18px;"></i>
                            Tolak Pengajuan
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.leave.reject', $leaveRequest->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Alasan Penolakan <span style="color: var(--danger);">*</span></label>
                                <textarea name="admin_notes" rows="3" class="form-control"
                                    placeholder="Jelaskan alasan penolakan..." required></textarea>
                                @error('admin_notes')
                                    <span
                                        style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                        <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                        {{ $message }}
                                    </span>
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