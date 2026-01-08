@extends('layouts.app')

@section('title', 'Dashboard Wali Kelas')

@section('content')
<div class="mb-4">
    <h1 class="h2 mb-3">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard Wali Kelas
    </h1>
    @if(auth()->user()->kelas)
    <div class="alert alert-info mb-0">
        <i class="bi bi-info-circle me-2"></i>Kelas: <strong>{{ auth()->user()->kelas }}</strong>
    </div>
    @endif
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-people text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Total Siswa</p>
                        <h3 class="mb-0">{{ $stats['total_siswa'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-check-circle text-success fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Siswa Ikut Ekskul</p>
                        <h3 class="mb-0">{{ $stats['total_siswa_ikut_ekskul'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-book text-info fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Ekskul Diikuti</p>
                        <h3 class="mb-0">{{ $stats['total_ekskul_diikuti'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-people me-2"></i>Daftar Siswa
                </h5>
                <a href="{{ route('walikelas.siswa.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>NIS</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswa->take(5) as $s)
                            <tr>
                                <td>{{ $s->name }}</td>
                                <td>{{ $s->nomor_induk ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('walikelas.siswa.show', $s) }}" class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Tidak ada data siswa</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-book me-2"></i>Ekskul yang Diikuti Siswa
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Ekskul</th>
                                <th>Jumlah Siswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ekskulSiswa->take(5) as $eks)
                            <tr>
                                <td><strong>{{ $eks['ekstrakurikuler']->nama }}</strong></td>
                                <td>
                                    <span class="badge bg-primary">{{ $eks['jumlah_siswa'] }} siswa</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Belum ada siswa yang mengikuti ekskul</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
