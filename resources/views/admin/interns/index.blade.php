@extends('admin.layouts.app')

@section('title', 'Data Internship')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Internship</h3>
            <a href="{{ route('admin.interns.create') }}" class="btn btn-primary">
                <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
                Tambah Internship
            </a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM/NIS</th>
                            <th>Nama</th>
                            <th>Institusi</th>
                            <th>Divisi</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($interns as $index => $intern)
                            <tr>
                                <td>{{ ($interns->currentPage() - 1) * $interns->perPage() + $index + 1 }}</td>
                                <td style="font-family: monospace;">{{ $intern->nim }}</td>
                                <td style="font-weight: 500;">{{ $intern->nama }}</td>
                                <td>{{ $intern->institusi ?? '-' }}</td>
                                <td>{{ $intern->divisi }}</td>
                                <td style="font-size: 12px;">{{ $intern->periode_label }}</td>
                                <td>
                                    <span class="badge {{ $intern->status_badge }}">{{ $intern->status_label }}</span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.interns.edit', $intern) }}" class="btn btn-outline"
                                            style="padding: 6px 12px;">
                                            <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <form action="{{ route('admin.interns.destroy', $intern) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus internship ini?')">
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
                                <td colspan="8" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                    Belum ada data internship
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($interns->hasPages())
                <div style="margin-top: 20px;">
                    {{ $interns->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush
