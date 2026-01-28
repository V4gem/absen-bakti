@extends('admin.layouts.app')

@section('title', 'Data Pegawai')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Pegawai</h3>
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
                Tambah Pegawai
            </a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Departemen</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $index => $employee)
                            <tr>
                                <td>{{ ($employees->currentPage() - 1) * $employees->perPage() + $index + 1 }}</td>
                                <td style="font-family: monospace;">{{ $employee->nik }}</td>
                                <td style="font-weight: 500;">{{ $employee->nama }}</td>
                                <td>{{ $employee->jabatan }}</td>
                                <td>{{ $employee->departemen ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $employee->status_badge }}">{{ $employee->status_label }}</span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline"
                                            style="padding: 6px 12px;">
                                            <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pegawai ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" style="padding: 6px 12px;">
                                                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                    Belum ada data pegawai
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($employees->hasPages())
                <div style="margin-top: 20px;">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush