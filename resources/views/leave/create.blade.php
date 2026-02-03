@extends('layouts.app')

@section('content')
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="margin-bottom: 24px;">
            <a href="{{ route('leave.index') }}"
                style="color: var(--secondary); text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 14px; margin-bottom: 16px;">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                Kembali
            </a>
            <h2 style="font-size: 24px; font-weight: 700; margin: 0;">Ajukan Izin/Sakit</h2>
            <p style="color: var(--text-muted); margin-top: 8px; font-size: 14px;">Isi form berikut untuk mengajukan izin
                atau sakit</p>
        </div>

        @if($errors->any())
            <div
                style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.5); color: #ef4444; padding: 16px; border-radius: 12px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('leave.store') }}" method="POST" enctype="multipart/form-data"
            style="background: var(--card); border-radius: 16px; padding: 24px; border: 1px solid var(--border);">
            @csrf

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Jenis Pengajuan <span
                        style="color: #ef4444;">*</span></label>
                <div style="display: flex; gap: 12px;">
                    <label
                        style="flex: 1; display: flex; align-items: center; gap: 12px; background: rgba(0,0,0,0.2); padding: 16px; border-radius: 12px; cursor: pointer; border: 2px solid {{ old('type') === 'izin' ? 'var(--secondary)' : 'transparent' }};">
                        <input type="radio" name="type" value="izin" {{ old('type') === 'izin' ? 'checked' : '' }} required
                            style="accent-color: var(--secondary);">
                        <div>
                            <span style="font-weight: 600;">Izin</span>
                            <p style="margin: 4px 0 0; font-size: 12px; color: var(--text-muted);">Keperluan
                                pribadi/keluarga</p>
                        </div>
                    </label>
                    <label
                        style="flex: 1; display: flex; align-items: center; gap: 12px; background: rgba(0,0,0,0.2); padding: 16px; border-radius: 12px; cursor: pointer; border: 2px solid {{ old('type') === 'sakit' ? 'var(--secondary)' : 'transparent' }};">
                        <input type="radio" name="type" value="sakit" {{ old('type') === 'sakit' ? 'checked' : '' }} required
                            style="accent-color: var(--secondary);">
                        <div>
                            <span style="font-weight: 600;">Sakit</span>
                            <p style="margin: 4px 0 0; font-size: 12px; color: var(--text-muted);">Kondisi kesehatan</p>
                        </div>
                    </label>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Tanggal <span
                        style="color: #ef4444;">*</span></label>
                <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}"
                    style="width: 100%; padding: 14px 16px; border-radius: 12px; border: 1px solid var(--border); background: rgba(0,0,0,0.2); color: var(--text); font-size: 14px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Alasan <span
                        style="color: #ef4444;">*</span></label>
                <textarea name="reason" rows="4" required placeholder="Jelaskan alasan izin/sakit Anda..."
                    style="width: 100%; padding: 14px 16px; border-radius: 12px; border: 1px solid var(--border); background: rgba(0,0,0,0.2); color: var(--text); font-size: 14px; resize: vertical;">{{ old('reason') }}</textarea>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Upload Dokumen <span
                        style="color: var(--text-muted); font-weight: normal;">(Opsional)</span></label>
                <p style="color: var(--text-muted); font-size: 12px; margin-bottom: 12px;">Surat dokter atau bukti lainnya
                    (JPG, PNG, PDF - Maks 5MB)</p>
                <input type="file" name="document" accept=".jpg,.jpeg,.png,.pdf"
                    style="width: 100%; padding: 14px 16px; border-radius: 12px; border: 1px solid var(--border); background: rgba(0,0,0,0.2); color: var(--text); font-size: 14px;">
            </div>

            <button type="submit"
                style="width: 100%; padding: 16px; background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%); color: var(--primary-dark); font-size: 16px; font-weight: 700; border: none; border-radius: 12px; cursor: pointer;">
                Kirim Pengajuan
            </button>
        </form>
    </div>

    @push('scripts')
        <script>
            lucide.createIcons();
        </script>
    @endpush
@endsection