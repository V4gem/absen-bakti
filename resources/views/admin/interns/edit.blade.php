@extends('admin.layouts.app')

@section('title', 'Edit Internship')

@section('content')
    <div class="card animate-fade-in">
        <div class="card-header">
            <h3 class="card-title">Edit Data Internship</h3>
            <a href="{{ route('admin.interns.index') }}" class="btn btn-outline">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.interns.update', $intern) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Data Pribadi -->
                <div class="form-section-title">
                    <i data-lucide="user"></i>
                    Data Pribadi
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">NIM/NIS <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="nim" class="form-control" value="{{ old('nim', $intern->nim) }}" required
                            placeholder="Nomor Induk Mahasiswa/Siswa">
                        <span style="color: var(--text-muted); font-size: 12px; margin-top: 4px; display: block;">Nomor
                            induk mahasiswa/siswa</span>
                        @error('nim')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $intern->nama) }}"
                            required>
                        @error('nama')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin <span style="color: var(--danger);">*</span></label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="L" {{ old('jenis_kelamin', $intern->jenis_kelamin) === 'L' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $intern->jenis_kelamin) === 'P' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="telepon" class="form-control"
                            value="{{ old('telepon', $intern->telepon) }}" placeholder="08xxxxxxxxxx">
                        @error('telepon')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"
                        placeholder="Alamat lengkap...">{{ old('alamat', $intern->alamat) }}</textarea>
                    @error('alamat')
                        <span
                            style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                            <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Data Akun & Magang -->
                <div class="form-section-title" style="margin-top: 32px;">
                    <i data-lucide="briefcase"></i>
                    Data Akun & Magang
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Email <span style="color: var(--danger);">*</span></label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $intern->user->email) }}" required>
                        @error('email')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="Kosongkan jika tidak ingin mengubah">
                        @error('password')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Institusi Asal</label>
                        <input type="text" name="institusi" class="form-control"
                            value="{{ old('institusi', $intern->institusi) }}" placeholder="Universitas / Sekolah">
                        @error('institusi')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Divisi Penempatan <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="divisi" class="form-control" value="{{ old('divisi', $intern->divisi) }}"
                            required>
                        @error('divisi')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status <span style="color: var(--danger);">*</span></label>
                        <select name="status" class="form-control" id="statusSelect" required onchange="toggleReason()">
                            <option value="aktif" {{ old('status', $intern->status) === 'aktif' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="nonaktif" {{ old('status', $intern->status) === 'nonaktif' ? 'selected' : '' }}>
                                Non-aktif</option>
                            <option value="selesai" {{ old('status', $intern->status) === 'selesai' ? 'selected' : '' }}>
                                Selesai</option>
                        </select>
                    </div>

                    <div class="form-group" id="reasonGroup" style="display: none;">
                        <label class="form-label">Alasan Non-aktif <span style="color: var(--danger);">*</span></label>
                        <textarea name="status_reason" class="form-control" rows="2"
                            placeholder="Alasan status non-aktif...">{{ old('status_reason', $intern->status_reason) }}</textarea>
                        @error('status_reason')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Pembimbing</label>
                        <input type="text" name="pembimbing" class="form-control"
                            value="{{ old('pembimbing', $intern->pembimbing) }}"
                            placeholder="Nama pembimbing dari perusahaan">
                        @error('pembimbing')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Periode Mulai</label>
                        <input type="date" name="periode_mulai" class="form-control"
                            value="{{ old('periode_mulai', $intern->periode_mulai?->format('Y-m-d')) }}">
                        @error('periode_mulai')
                            <span
                                style="color: var(--danger); font-size: 12px; display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                                <i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Periode Selesai</label>
                        <input type="date" name="periode_selesai" class="form-control"
                            value="{{ old('periode_selesai', $intern->periode_selesai?->format('Y-m-d')) }}">
                        @error('periode_selesai')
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
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.interns.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        lucide.createIcons();

        function toggleReason() {
            const status = document.getElementById('statusSelect').value;
            const reasonGroup = document.getElementById('reasonGroup');

            if (status === 'nonaktif') {
                reasonGroup.style.display = 'block';
                reasonGroup.querySelector('textarea').required = true;
            } else {
                reasonGroup.style.display = 'none';
                reasonGroup.querySelector('textarea').required = false;
            }
        }

        // Initial check
        document.addEventListener('DOMContentLoaded', toggleReason);
    </script>
@endpush