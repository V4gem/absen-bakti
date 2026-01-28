@extends('admin.layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">Form Edit Pegawai</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.employees.update', $employee) }}">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">NIK (Nomor Induk Karyawan) *</label>
                        <input type="text" name="nik" class="form-control @error('nik') border-danger @enderror"
                            value="{{ old('nik', $employee->nik) }}" required>
                        @error('nik')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="nama" class="form-control @error('nama') border-danger @enderror"
                            value="{{ old('nama', $employee->nama) }}" required>
                        @error('nama')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') border-danger @enderror"
                            value="{{ old('email', $employee->user->email) }}" required>
                        @error('email')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Reset Password</label>
                        <input type="text" name="password" class="form-control"
                            placeholder="Kosongkan jika tidak ingin mengubah">
                        <span style="font-size: 12px; color: #64748b;">Min. 6 karakter</span>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Jabatan *</label>
                        <input type="text" name="jabatan" class="form-control @error('jabatan') border-danger @enderror"
                            value="{{ old('jabatan', $employee->jabatan) }}" required>
                        @error('jabatan')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Departemen</label>
                        <input type="text" name="departemen" class="form-control"
                            value="{{ old('departemen', $employee->departemen) }}">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="L" {{ old('jenis_kelamin', $employee->jenis_kelamin) === 'L' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $employee->jenis_kelamin) === 'P' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Masuk Kerja</label>
                        <input type="date" name="tanggal_masuk" class="form-control"
                            value="{{ old('tanggal_masuk', $employee->tanggal_masuk?->format('Y-m-d')) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-control" required>
                            <option value="aktif" {{ old('status', $employee->status) === 'aktif' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="nonaktif" {{ old('status', $employee->status) === 'nonaktif' ? 'selected' : '' }}>
                                Non-aktif</option>
                            <option value="cuti" {{ old('status', $employee->status) === 'cuti' ? 'selected' : '' }}>Cuti
                            </option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $employee->telepon) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $employee->alamat) }}</textarea>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        Update
                    </button>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush