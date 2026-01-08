@extends('layouts.app')

@section('title', 'Daftar Pendaftaran')

@section('content')
<div class="mb-4">
    <h1 class="h2 mb-0">
        <i class="bi bi-clipboard-check me-2"></i>Daftar Pendaftaran
    </h1>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="ekstrakurikuler_id" class="form-label">Ekstrakurikuler</label>
                <select name="ekstrakurikuler_id" id="ekstrakurikuler_id" class="form-select">
                    <option value="">Semua Ekstrakurikuler</option>
                    @foreach($ekstrakurikuler_list as $id => $nama)
                        <option value="{{ $id }}" {{ request('ekstrakurikuler_id') == $id ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if(request()->anyFilled(['ekstrakurikuler_id', 'status', 'search']))
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Siswa</th>
                        <th>Ekstrakurikuler</th>
                        <th>Pembina</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftaran as $p)
                    <tr>
                        <td><strong>{{ $p->siswa->name }}</strong></td>
                        <td>{{ $p->ekstrakurikuler->nama }}</td>
                        <td>{{ $p->ekstrakurikuler->pembina->name }}</td>
                        <td>{{ $p->tanggal_pendaftaran->format('d M Y') }}</td>
                        <td>
                            @if($p->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($p->status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pendaftaran.show', $p) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada pendaftaran</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pendaftaran->hasPages())
    <div class="card-footer bg-white border-top">
        {{ $pendaftaran->links() }}
    </div>
    @endif
</div>
@endsection
