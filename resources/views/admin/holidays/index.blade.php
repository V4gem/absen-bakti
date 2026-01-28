@extends('admin.layouts.app')

@section('title', 'Kelola Hari Libur')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Kelola Hari Libur</h3>
            <a href="{{ route('admin.holidays.create') }}" class="btn btn-primary">
                <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
                Tambah Libur
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success" style="margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Libur</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Durasi</th>
                            <th>Tipe</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($holidays as $index => $holiday)
                            <tr>
                                <td>{{ ($holidays->currentPage() - 1) * $holidays->perPage() + $index + 1 }}</td>
                                <td style="font-weight: 500;">{{ $holiday->name }}</td>
                                <td>{{ $holiday->start_date->format('d M Y') }}</td>
                                <td>{{ $holiday->end_date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge badge-info">{{ $holiday->duration }} hari</span>
                                </td>
                                <td>
                                    @switch($holiday->type)
                                        @case('national')
                                            <span class="badge badge-danger">Libur Nasional</span>
                                            @break
                                        @case('company')
                                            <span class="badge badge-warning">Libur Perusahaan</span>
                                            @break
                                        @case('collective_leave')
                                            <span class="badge" style="background: #E9D5FF; color: #7C3AED;">Cuti Bersama</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.holidays.edit', $holiday) }}" class="btn btn-outline"
                                            style="padding: 6px 12px;">
                                            <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <form action="{{ route('admin.holidays.destroy', $holiday) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus?')">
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
                                    Belum ada hari libur yang ditambahkan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($holidays->hasPages())
                <div style="margin-top: 20px;">
                    {{ $holidays->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush
