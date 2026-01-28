@extends('admin.layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">Form Tambah Pegawai</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.employees.store') }}">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">NIK (Nomor Induk Karyawan) *</label>
                        <input type="text" name="nik" class="form-control @error('nik') border-danger @enderror"
                            value="{{ old('nik') }}" required placeholder="contoh: EMP001">
                        @error('nik')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="nama" class="form-control @error('nama') border-danger @enderror"
                            value="{{ old('nama') }}" required placeholder="Nama lengkap pegawai">
                        @error('nama')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') border-danger @enderror"
                            value="{{ old('email') }}" required placeholder="email@perusahaan.com">
                        @error('email')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="text" name="password" class="form-control"
                            placeholder="Kosongkan untuk menggunakan NIK">
                        <span style="font-size: 12px; color: #64748b;">Jika kosong, password = NIK</span>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Jabatan *</label>
                        <input type="text" name="jabatan" class="form-control @error('jabatan') border-danger @enderror"
                            value="{{ old('jabatan') }}" required placeholder="contoh: Staff IT">
                        @error('jabatan')
                            <span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Departemen</label>
                        <input type="text" name="departemen" class="form-control" value="{{ old('departemen') }}"
                            placeholder="contoh: IT, HRD, Finance">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Masuk Kerja</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-control" required>
                            <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Non-aktif</option>
                            <option value="cuti" {{ old('status') === 'cuti' ? 'selected' : '' }}>Cuti</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}"
                        placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"
                        placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        Simpan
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