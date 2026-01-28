@extends('admin.layouts.app')

@section('title', 'Tambah Hari Libur')

@section('content')
    <div class="card" style="max-width: 700px;">
        <div class="card-header">
            <h3 class="card-title">Form Tambah Hari Libur</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.holidays.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nama Hari Libur *</label>
                    <input type="text" name="name" class="form-control @error('name') border-danger @enderror"
                        value="{{ old('name') }}" required placeholder="contoh: Libur Semester Ganjil 2025/2026">
                    @error('name')
                        <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai *</label>
                        <input type="date" name="start_date"
                            class="form-control @error('start_date') border-danger @enderror"
                            value="{{ old('start_date') }}" required>
                        @error('start_date')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai *</label>
                        <input type="date" name="end_date" class="form-control @error('end_date') border-danger @enderror"
                            value="{{ old('end_date') }}" required>
                        @error('end_date')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Tipe Libur *</label>
                    <select name="type" class="form-control @error('type') border-danger @enderror" required>
                        <option value="">Pilih Tipe</option>
                        <option value="national" {{ old('type') === 'national' ? 'selected' : '' }}>Libur Nasional</option>
                        <option value="company" {{ old('type') === 'company' ? 'selected' : '' }}>Libur Perusahaan</option>
                        <option value="collective_leave" {{ old('type') === 'collective_leave' ? 'selected' : '' }}>Cuti
                            Bersama</option>
                    </select>
                    @error('type')
                        <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Keterangan (opsional)</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Keterangan tambahan...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }}
                            style="width: 18px; height: 18px; accent-color: var(--primary);">
                        <span>Libur berulang setiap tahun (untuk hari besar nasional)</span>
                    </label>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        Simpan
                    </button>
                    <a href="{{ route('admin.holidays.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush