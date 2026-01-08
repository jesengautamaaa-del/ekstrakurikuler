@extends('layouts.app')

@section('title', 'Manajemen Ekstrakurikuler')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">
        <i class="bi bi-book me-2"></i>Manajemen Ekstrakurikuler
    </h1>
    <a href="{{ route('admin.ekstrakurikuler.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Ekstrakurikuler
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Instruktur</th>
                        <th>Hari</th>
                        <th>Status Pendaftaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ekstrakurikuler as $eks)
                    <tr>
                        <td><strong>{{ $eks->nama }}</strong></td>
                        <td>{{ $eks->pembina->name }}</td>
                        <td>{{ $eks->hari ?? '-' }}</td>
                        <td>
                            @if($eks->status_pendaftaran)
                                <span class="badge bg-success">Buka</span>
                            @else
                                <span class="badge bg-danger">Tutup</span>
                            @endif
                        </td>
                        <td>
                            @if($eks->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.ekstrakurikuler.show', $eks) }}" class="btn btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.ekstrakurikuler.edit', $eks) }}" class="btn btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.ekstrakurikuler.destroy', $eks) }}" method="POST" class="d-inline" 
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus ekstrakurikuler ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada ekstrakurikuler</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($ekstrakurikuler->hasPages())
    <div class="card-footer bg-white border-top">
        {{ $ekstrakurikuler->links() }}
    </div>
    @endif
</div>
@endsection
