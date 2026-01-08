@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="mb-4">
    <h1 class="h2 mb-0">
        <i class="bi bi-person-badge me-2"></i>Data Siswa
    </h1>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <form method="GET" action="{{ route('admin.siswa.index') }}" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari nama/email/NIS..." 
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="kelas" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas_list as $kelas)
                        <option value="{{ $kelas }}" {{ request('kelas') == $kelas ? 'selected' : '' }}>{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="jurusan" class="form-select">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusan_list as $jurusan)
                        <option value="{{ $jurusan }}" {{ request('jurusan') == $jurusan ? 'selected' : '' }}>{{ $jurusan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="is_active" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-funnel"></i>
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Rombel</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                    <tr>
                        <td><strong>{{ $s->name }}</strong></td>
                        <td>{{ $s->nomor_induk ?? '-' }}</td>
                        <td>{{ $s->kelas ?? '-' }}</td>
                        <td>{{ $s->jurusan ?? '-' }}</td>
                        <td>{{ $s->rombel->nama_rombel ?? '-' }}</td>
                        <td>
                            @if($s->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.siswa.show', $s) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data siswa</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($siswa->hasPages())
    <div class="card-footer bg-white border-top">
        {{ $siswa->links() }}
    </div>
    @endif
</div>
@endsection
