<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Manajemen Ekstrakurikuler')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>Ekstrakurikuler
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                <i class="bi bi-people me-1"></i>Manajemen User
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.ekstrakurikuler.*') ? 'active' : '' }}" href="{{ route('admin.ekstrakurikuler.index') }}">
                                <i class="bi bi-book me-1"></i>Ekstrakurikuler
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}" href="{{ route('admin.siswa.index') }}">
                                <i class="bi bi-person-badge me-1"></i>Siswa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.nilai.*') ? 'active' : '' }}" href="{{ route('admin.nilai.index') }}">
                                <i class="bi bi-star me-1"></i>Nilai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}" href="{{ route('admin.pendaftaran.index') }}">
                                <i class="bi bi-clipboard-check me-1"></i>Pendaftaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}" href="{{ route('admin.anggota.index') }}">
                                <i class="bi bi-person-check me-1"></i>Anggota
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}" href="{{ route('admin.kegiatan.index') }}">
                                <i class="bi bi-calendar-event me-1"></i>Kegiatan
                            </a>
                        </li>
                    @elseif(auth()->user()->isPembina())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('instruktur.ekstrakurikuler.*') ? 'active' : '' }}" href="{{ route('instruktur.ekstrakurikuler.index') }}">
                                <i class="bi bi-book me-1"></i>Ekstrakurikuler
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('instruktur.pendaftaran.*') ? 'active' : '' }}" href="{{ route('instruktur.pendaftaran.index') }}">
                                <i class="bi bi-clipboard-check me-1"></i>Registrasi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('instruktur.anggota.*') ? 'active' : '' }}" href="{{ route('instruktur.anggota.index') }}">
                                <i class="bi bi-people me-1"></i>Anggota
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('instruktur.kegiatan.*') ? 'active' : '' }}" href="{{ route('instruktur.kegiatan.index') }}">
                                <i class="bi bi-calendar-check me-1"></i>Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('instruktur.nilai.*') ? 'active' : '' }}" href="{{ route('instruktur.nilai.index') }}">
                                <i class="bi bi-star me-1"></i>Nilai
                            </a>
                        </li>
                    @elseif(auth()->user()->isWalikelas())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('walikelas.siswa.*') ? 'active' : '' }}" href="{{ route('walikelas.siswa.index') }}">
                                <i class="bi bi-person-badge me-1"></i>Siswa
                            </a>
                        </li>
                    @elseif(auth()->user()->isSiswa())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('siswa.kegiatan.*') ? 'active' : '' }}" href="{{ route('siswa.kegiatan.index') }}">
                                <i class="bi bi-calendar-check me-1"></i>Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('siswa.pendaftaran.*') ? 'active' : '' }}" href="{{ route('siswa.pendaftaran.index') }}">
                                <i class="bi bi-clipboard-check me-1"></i>Daftar Ekskul
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('siswa.nilai.*') ? 'active' : '' }}" href="{{ route('siswa.nilai.index') }}">
                                <i class="bi bi-star me-1"></i>Nilai
                            </a>
                        </li>
                    @endif
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            <span class="badge bg-light text-dark ms-2">{{ ucfirst(auth()->user()->role) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    <main class="py-4">
        <div class="container-fluid px-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h5 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Terjadi Kesalahan!</h5>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>
