@extends('admin.layouts.app')

@section('title', 'Pengaturan Waktu Absensi')

@section('content')
    <div class="card" style="max-width: 700px;">
        <div class="card-header">
            <h3 class="card-title">Pengaturan Waktu Absensi</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf

                <div style="background: var(--primary-light); padding: 16px; border-radius: 12px; margin-bottom: 24px;">
                    <div style="display: flex; align-items: center; gap: 12px; color: var(--primary-dark);">
                        <i data-lucide="info" style="width: 20px; height: 20px;"></i>
                        <p style="margin: 0; font-size: 14px;">
                            Atur rentang waktu untuk absen masuk dan pulang. Siswa yang absen lebih dari waktu toleransi
                            keterlambatan akan dicatat sebagai "Terlambat".
                        </p>
                    </div>
                </div>

                <h4 style="margin-bottom: 16px; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="sunrise" style="width: 20px; height: 20px; color: var(--accent);"></i>
                    Jam Masuk
                </h4>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div class="form-group">
                        <label class="form-label">Mulai</label>
                        <input type="time" name="check_in_start" class="form-control"
                            value="{{ old('check_in_start', substr($setting->check_in_start, 0, 5)) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Selesai</label>
                        <input type="time" name="check_in_end" class="form-control"
                            value="{{ old('check_in_end', substr($setting->check_in_end, 0, 5)) }}" required>
                    </div>
                </div>

                <h4 style="margin-bottom: 16px; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="sunset" style="width: 20px; height: 20px; color: var(--secondary);"></i>
                    Jam Pulang
                </h4>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div class="form-group">
                        <label class="form-label">Mulai</label>
                        <input type="time" name="check_out_start" class="form-control"
                            value="{{ old('check_out_start', substr($setting->check_out_start, 0, 5)) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Selesai</label>
                        <input type="time" name="check_out_end" class="form-control"
                            value="{{ old('check_out_end', substr($setting->check_out_end, 0, 5)) }}" required>
                    </div>
                </div>

                <h4 style="margin-bottom: 16px; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="clock" style="width: 20px; height: 20px; color: var(--danger);"></i>
                    Toleransi Keterlambatan
                </h4>

                <div class="form-group" style="max-width: 200px;">
                    <label class="form-label">Menit</label>
                    <input type="time" name="late_tolerance" class="form-control"
                        value="{{ old('late_tolerance', substr($setting->late_tolerance, 0, 5)) }}" required>
                    <small style="color: var(--text-secondary);">Format: HH:MM (contoh: 00:15 = 15 menit)</small>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 32px;">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush