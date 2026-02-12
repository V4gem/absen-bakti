@extends('admin.layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <div class="card animate-fade-in">
        <div class="card-header">
            <h3 class="card-title">Pengaturan Waktu Absensi</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')

                <div class="form-section-title">
                    <i data-lucide="log-in"></i>
                    Jam Masuk
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 32px;">
                    <div class="form-group">
                        <label class="form-label">Jam Mulai Absensi Masuk <span
                                style="color: var(--danger);">*</span></label>
                        <input type="time" name="checkin_start" class="form-control"
                            value="{{ old('checkin_start', $settings->checkin_start ?? '07:00') }}" required>
                        <span style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                            Waktu paling awal peserta dapat melakukan absensi masuk
                        </span>
                        @error('checkin_start')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jam Selesai Absensi Masuk <span
                                style="color: var(--danger);">*</span></label>
                        <input type="time" name="checkin_end" class="form-control"
                            value="{{ old('checkin_end', $settings->checkin_end ?? '09:00') }}" required>
                        <span style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                            Waktu paling akhir peserta dapat melakukan absensi masuk
                        </span>
                        @error('checkin_end')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-section-title">
                    <i data-lucide="log-out"></i>
                    Jam Pulang
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 32px;">
                    <div class="form-group">
                        <label class="form-label">Jam Mulai Absensi Pulang <span
                                style="color: var(--danger);">*</span></label>
                        <input type="time" name="checkout_start" class="form-control"
                            value="{{ old('checkout_start', $settings->checkout_start ?? '16:00') }}" required>
                        <span style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                            Waktu paling awal peserta dapat melakukan absensi pulang
                        </span>
                        @error('checkout_start')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-section-title">
                    <i data-lucide="clock"></i>
                    Toleransi Keterlambatan
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Toleransi Terlambat (menit) <span
                                style="color: var(--danger);">*</span></label>
                        <input type="number" name="late_tolerance" class="form-control"
                            value="{{ old('late_tolerance', $settings->late_tolerance ?? 15) }}" required min="0" max="120">
                        <span style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                            Jumlah menit toleransi setelah jam masuk sebelum dianggap terlambat. Contoh: 15 menit berarti
                            absensi masuk setelah 08:15 dianggap terlambat.
                        </span>
                        @error('late_tolerance')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div
                    style="display: flex; gap: 12px; margin-top: 32px; padding-top: 20px; border-top: 1px solid var(--border);">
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