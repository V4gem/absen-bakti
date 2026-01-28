@extends('admin.layouts.app')

@section('title', 'Edit Jurusan')

@section('content')
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">Form Edit Jurusan</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.departments.update', $department) }}">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Kode *</label>
                        <input type="text" name="kode" class="form-control" value="{{ old('kode', $department->kode) }}"
                            maxlength="10" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Jurusan *</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $department->nama) }}"
                            required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="3">{{ old('deskripsi', $department->deskripsi) }}</textarea>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        Update
                    </button>
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush