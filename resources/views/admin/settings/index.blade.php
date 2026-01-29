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

                <div style="margin-bottom: 24px;">
                    <div class="form-group" style="max-width: 200px;">
                        <label class="form-label">Mulai Jam Pulang</label>
                        <input type="time" name="check_out_start" class="form-control"
                            value="{{ old('check_out_start', substr($setting->check_out_start, 0, 5)) }}" required>
                    </div>
                    <small style="color: var(--text-secondary); display: block; margin-top: 8px;">
                        <i data-lucide="info"
                            style="width: 14px; height: 14px; display: inline-block; vertical-align: middle;"></i>
                        Absen pulang bisa dilakukan mulai jam ini sampai tengah malam (00:00) untuk mengakomodasi lembur.
                    </small>
                </div>

                <h4 style="margin-bottom: 16px; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="clock" style="width: 20px; height: 20px; color: var(--danger);"></i>
                    Toleransi Keterlambatan
                </h4>

                <div class="form-group" style="max-width: 200px;">
                    <label class="form-label">Durasi Toleransi (Menit)</label>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <input type="number" name="late_tolerance_minutes" class="form-control"
                            value="{{ old('late_tolerance_minutes', $toleranceMinutes ?? 30) }}" min="0" max="180" required
                            style="text-align: center; font-size: 18px; font-weight: 600;">
                        <span style="color: var(--text-secondary); font-weight: 500;">menit</span>
                    </div>
                </div>

                <div
                    style="background: #fef3c7; padding: 16px; border-radius: 12px; margin-top: 16px; border-left: 4px solid #f59e0b;">
                    <div style="display: flex; align-items: flex-start; gap: 12px;">
                        <i data-lucide="lightbulb"
                            style="width: 20px; height: 20px; color: #b45309; flex-shrink: 0; margin-top: 2px;"></i>
                        <div style="font-size: 13px; color: #92400e;">
                            <p style="margin: 0 0 8px 0; font-weight: 600;">Cara Kerja Toleransi:</p>
                            <p style="margin: 0 0 4px 0;">• Masukkan jumlah <strong>menit</strong> toleransi keterlambatan
                            </p>
                            <p style="margin: 0 0 4px 0;">• Toleransi dihitung dari <strong>Jam Masuk Mulai</strong></p>
                            <p style="margin: 0 0 8px 0;">• Absen setelah batas toleransi = <strong>Terlambat</strong></p>
                            <p style="margin: 0; padding: 8px 12px; background: rgba(0,0,0,0.05); border-radius: 6px;">
                                <strong>Contoh:</strong> Jam Masuk 05:30 + Toleransi 30 menit = Batas tepat waktu
                                <strong>06:00</strong><br>
                                Absen sebelum 06:00 → Hadir, Absen setelah 06:00 → Terlambat
                            </p>
                        </div>
                    </div>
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