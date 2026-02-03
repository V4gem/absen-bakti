@extends('layouts.app')

@section('content')
    <div class="container" style="max-width: 800px; margin: 0 auto; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 24px; font-weight: 700; margin: 0;">Pengajuan Izin/Sakit</h2>
            <a href="{{ route('leave.create') }}"
                style="background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%); color: var(--primary-dark); padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="plus" style="width: 18px; height: 18px;"></i>
                Ajukan
            </a>
        </div>

        @if(session('success'))
            <div
                style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.5); color: #10b981; padding: 16px; border-radius: 12px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if($leaveRequests->isEmpty())
            <div style="background: var(--card); border-radius: 16px; padding: 60px 20px; text-align: center;">
                <i data-lucide="file-text"
                    style="width: 48px; height: 48px; color: var(--text-muted); margin-bottom: 16px;"></i>
                <p style="color: var(--text-muted); margin: 0;">Belum ada pengajuan izin/sakit</p>
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @foreach($leaveRequests as $request)
                    <div style="background: var(--card); border-radius: 16px; padding: 20px; border: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                            <div>
                                <span
                                    style="background: {{ $request->type === 'sakit' ? 'rgba(245, 158, 11, 0.2)' : 'rgba(59, 130, 246, 0.2)' }}; color: {{ $request->type === 'sakit' ? '#f59e0b' : '#3b82f6' }}; padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 600;">
                                    {{ $request->getTypeLabel() }}
                                </span>
                                <span
                                    style="background: {{ $request->status === 'approved' ? 'rgba(16, 185, 129, 0.2)' : ($request->status === 'rejected' ? 'rgba(239, 68, 68, 0.2)' : 'rgba(245, 158, 11, 0.2)') }}; color: {{ $request->status === 'approved' ? '#10b981' : ($request->status === 'rejected' ? '#ef4444' : '#f59e0b') }}; padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; margin-left: 8px;">
                                    {{ $request->getStatusLabel() }}
                                </span>
                            </div>
                            <span style="color: var(--text-muted); font-size: 13px;">
                                {{ $request->date->format('d M Y') }}
                            </span>
                        </div>
                        <p style="color: var(--text); margin: 0 0 12px; font-size: 14px;">{{ $request->reason }}</p>
                        @if($request->document_path)
                            <a href="{{ Storage::url($request->document_path) }}" target="_blank"
                                style="color: var(--secondary); font-size: 13px; display: flex; align-items: center; gap: 4px; text-decoration: none;">
                                <i data-lucide="paperclip" style="width: 14px; height: 14px;"></i>
                                Lihat Dokumen
                            </a>
                        @endif
                        @if($request->admin_notes)
                            <div style="background: rgba(0,0,0,0.2); padding: 12px; border-radius: 8px; margin-top: 12px;">
                                <span style="color: var(--text-muted); font-size: 12px;">Catatan Admin:</span>
                                <p style="color: var(--text); margin: 4px 0 0; font-size: 13px;">{{ $request->admin_notes }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 24px;">
                {{ $leaveRequests->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            lucide.createIcons();
        </script>
    @endpush
@endsection