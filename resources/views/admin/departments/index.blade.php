@extends('admin.layouts.app')

@section('title', 'Data Jurusan')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Jurusan</h3>
            <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
                <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
                Tambah Jurusan
            </a>
        </div>
        <div class="card-body">
            <form method="GET" style="display: flex; gap: 16px; margin-bottom: 24px;">
                <div style="flex: 1; max-width: 300px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari jurusan..."
                        value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i data-lucide="search" style="width: 16px; height: 16px;"></i>
                    Cari
                </button>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Jurusan</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Kelas</th>
                            <th>Jumlah Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                            <tr>
                                <td>
                                    <span class="badge badge-info" style="font-size: 14px;">{{ $dept->kode }}</span>
                                </td>
                                <td style="font-weight: 500;">{{ $dept->nama }}</td>
                                <td style="color: var(--text-secondary); max-width: 300px;">
                                    {{ Str::limit($dept->deskripsi, 50) }}</td>
                                <td>{{ $dept->classes_count }} kelas</td>
                                <td>{{ $dept->students_count }} siswa</td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.departments.edit', $dept) }}" class="btn btn-outline btn-sm">
                                            <i data-lucide="edit" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.departments.destroy', $dept) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus jurusan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                    Tidak ada data jurusan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush