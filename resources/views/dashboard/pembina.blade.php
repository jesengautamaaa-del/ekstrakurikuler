@extends('layouts.app')

@section('title', 'Dashboard Instruktur')

@section('content')
<div class="mb-4">
    <h1 class="h2 mb-3">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard Instruktur
    </h1>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-book text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Total Ekstrakurikuler</p>
                        <h3 class="mb-0">{{ $stats['total_ekstrakurikuler'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-clock-history text-warning fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Pendaftaran Pending</p>
                        <h3 class="mb-0">{{ $stats['total_pendaftaran_pending'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-people text-success fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Total Anggota</p>
                        <h3 class="mb-0">{{ $stats['total_anggota'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-calendar-event text-info fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted small mb-1">Kegiatan Bulan Ini</p>
                        <h3 class="mb-0">{{ $stats['total_kegiatan_bulan_ini'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>Pendaftaran Pending
                </h5>
            </div>
            <div class="card-body">
                @forelse($pendaftaran_pending as $pendaftaran)
                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 fw-semibold">{{ $pendaftaran->siswa->name }}</p>
                            <p class="text-muted small mb-0">{{ $pendaftaran->ekstrakurikuler->nama }}</p>
                        </div>
                        <a href="{{ route('instruktur.pendaftaran.show', $pendaftaran) }}" class="btn btn-sm btn-outline-primary">
                            Detail
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center mb-0">Tidak ada pendaftaran pending</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar-check me-2"></i>Kegiatan Terdekat
                </h5>
            </div>
            <div class="card-body">
                @forelse($kegiatan_terdekat as $kegiatan)
                <div class="border-bottom py-3">
                    <p class="mb-1 fw-semibold">{{ $kegiatan->judul }}</p>
                    <p class="text-muted small mb-0">
                        {{ $kegiatan->ekstrakurikuler->nama }} - {{ $kegiatan->tanggal->format('d M Y') }}
                    </p>
                </div>
                @empty
                <p class="text-muted text-center mb-0">Tidak ada kegiatan terdekat</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
