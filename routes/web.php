<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EkstrakurikulerController as AdminEkstrakurikulerController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\AnggotaController as AdminAnggotaController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Pembina\EkstrakurikulerController as PembinaEkstrakurikulerController;
use App\Http\Controllers\Pembina\PendaftaranController as PembinaPendaftaranController;
use App\Http\Controllers\Pembina\AnggotaController as PembinaAnggotaController;
use App\Http\Controllers\Pembina\KegiatanController as PembinaKegiatanController;
use App\Http\Controllers\Pembina\PresensiController as PembinaPresensiController;
use App\Http\Controllers\Pembina\NilaiController as PembinaNilaiController;
use App\Http\Controllers\Walikelas\SiswaController as WalikelasSiswaController;
use App\Http\Controllers\Siswa\EkstrakurikulerController as SiswaEkstrakurikulerController;
use App\Http\Controllers\Siswa\PendaftaranController as SiswaPendaftaranController;
use App\Http\Controllers\Siswa\KegiatanController as SiswaKegiatanController;
use App\Http\Controllers\Siswa\NilaiController as SiswaNilaiController;
use Illuminate\Support\Facades\Route;
// Siswa Nilai (placeholder)
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Response;

// Route untuk guest (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Route untuk user yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route untuk Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Manajemen User
        Route::resource('users', UserController::class);
        
        // Manajemen Ekstrakurikuler
        Route::resource('ekstrakurikuler', AdminEkstrakurikulerController::class);
        
        // Data Siswa
        Route::get('siswa', [AdminSiswaController::class, 'index'])->name('siswa.index');
        Route::get('siswa/{siswa}', [AdminSiswaController::class, 'show'])->name('siswa.show');
        
        // Nilai
        Route::get('nilai', [AdminNilaiController::class, 'index'])->name('nilai.index');
        Route::get('nilai/cetak', [AdminNilaiController::class, 'cetak'])->name('nilai.cetak');
        Route::get('nilai/export-excel', [AdminNilaiController::class, 'exportExcel'])->name('nilai.export-excel');
        
        // Pendaftaran
        Route::get('pendaftaran', [AdminPendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('pendaftaran/{pendaftaran}', [AdminPendaftaranController::class, 'show'])->name('pendaftaran.show');
        
        // Anggota
        Route::get('anggota', [AdminAnggotaController::class, 'index'])->name('anggota.index');
        Route::get('anggota/{anggota}', [AdminAnggotaController::class, 'show'])->name('anggota.show');
        
        // Kegiatan
        Route::get('kegiatan', [AdminKegiatanController::class, 'index'])->name('kegiatan.index');
        Route::get('kegiatan/{kegiatan}', [AdminKegiatanController::class, 'show'])->name('kegiatan.show');
    });

    // Route untuk Instruktur (alias Pembina) - nama dan prefix baru
    Route::middleware('role:pembina')->prefix('instruktur')->name('instruktur.')->group(function () {
        // Manajemen Ekstrakurikuler
        Route::resource('ekstrakurikuler', PembinaEkstrakurikulerController::class);
        
        // Manajemen Pendaftaran
        Route::get('pendaftaran', [PembinaPendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('pendaftaran/{pendaftaran}', [PembinaPendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::post('pendaftaran/{pendaftaran}/approve', [PembinaPendaftaranController::class, 'approve'])->name('pendaftaran.approve');
        
        // Manajemen Anggota
        Route::get('anggota', [PembinaAnggotaController::class, 'index'])->name('anggota.index');
        Route::get('anggota/{anggota}', [PembinaAnggotaController::class, 'show'])->name('anggota.show');
        
        // Manajemen Kegiatan
        Route::resource('kegiatan', PembinaKegiatanController::class);
        
        // Presensi
        Route::get('kegiatan/{kegiatan}/presensi/create', [PembinaPresensiController::class, 'create'])->name('presensi.create');
        Route::post('kegiatan/{kegiatan}/presensi', [PembinaPresensiController::class, 'store'])->name('presensi.store');
        
        // Nilai
        Route::get('nilai', [PembinaNilaiController::class, 'index'])->name('nilai.index');
        Route::get('nilai/create', [PembinaNilaiController::class, 'create'])->name('nilai.create');
        Route::post('nilai', [PembinaNilaiController::class, 'store'])->name('nilai.store');
        Route::get('nilai/{nilai}/edit', [PembinaNilaiController::class, 'edit'])->name('nilai.edit');
        Route::put('nilai/{nilai}', [PembinaNilaiController::class, 'update'])->name('nilai.update');
        Route::get('nilai/cetak', [PembinaNilaiController::class, 'cetak'])->name('nilai.cetak');
        Route::get('nilai/export-excel', [PembinaNilaiController::class, 'exportExcel'])->name('nilai.export-excel');
    });

    // Route lama untuk Pembina dipertahankan (kompatibilitas)
    Route::middleware('role:pembina')->prefix('pembina')->name('pembina.')->group(function () {
        // Manajemen Ekstrakurikuler
        Route::resource('ekstrakurikuler', PembinaEkstrakurikulerController::class);
        
        // Manajemen Pendaftaran
        Route::get('pendaftaran', [PembinaPendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('pendaftaran/{pendaftaran}', [PembinaPendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::post('pendaftaran/{pendaftaran}/approve', [PembinaPendaftaranController::class, 'approve'])->name('pendaftaran.approve');
        
        // Manajemen Anggota
        Route::get('anggota', [PembinaAnggotaController::class, 'index'])->name('anggota.index');
        Route::get('anggota/{anggota}', [PembinaAnggotaController::class, 'show'])->name('anggota.show');
        
        // Manajemen Kegiatan
        Route::resource('kegiatan', PembinaKegiatanController::class);
        
        // Presensi
        Route::get('kegiatan/{kegiatan}/presensi/create', [PembinaPresensiController::class, 'create'])->name('presensi.create');
        Route::post('kegiatan/{kegiatan}/presensi', [PembinaPresensiController::class, 'store'])->name('presensi.store');
        
        // Nilai
        Route::get('nilai', [PembinaNilaiController::class, 'index'])->name('nilai.index');
        Route::get('nilai/create', [PembinaNilaiController::class, 'create'])->name('nilai.create');
        Route::post('nilai', [PembinaNilaiController::class, 'store'])->name('nilai.store');
        Route::get('nilai/{nilai}/edit', [PembinaNilaiController::class, 'edit'])->name('nilai.edit');
        Route::put('nilai/{nilai}', [PembinaNilaiController::class, 'update'])->name('nilai.update');
        Route::get('nilai/cetak', [PembinaNilaiController::class, 'cetak'])->name('nilai.cetak');
        Route::get('nilai/export-excel', [PembinaNilaiController::class, 'exportExcel'])->name('nilai.export-excel');
    });

    // Route untuk Siswa
    Route::middleware('role:siswa')->prefix('siswa')->name('siswa.')->group(function () {
        // Daftar Ekstrakurikuler
        Route::get('ekstrakurikuler', [SiswaEkstrakurikulerController::class, 'index'])->name('ekstrakurikuler.index');
        Route::get('ekstrakurikuler/{ekstrakurikuler}', [SiswaEkstrakurikulerController::class, 'show'])->name('ekstrakurikuler.show');
        
        // Pendaftaran
        Route::get('pendaftaran', [SiswaPendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('pendaftaran/create/{ekstrakurikuler}', [SiswaPendaftaranController::class, 'create'])->name('pendaftaran.create');
        Route::post('pendaftaran', [SiswaPendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('pendaftaran/status', [SiswaPendaftaranController::class, 'status'])->name('pendaftaran.status');
        Route::get('pendaftaran/{pendaftaran}', [SiswaPendaftaranController::class, 'show'])->name('pendaftaran.show');
        
        // Kegiatan
        Route::get('kegiatan', [SiswaKegiatanController::class, 'index'])->name('kegiatan.index');
        Route::get('kegiatan/{kegiatan}', [SiswaKegiatanController::class, 'show'])->name('kegiatan.show');

        // Nilai
        Route::get('nilai', [SiswaNilaiController::class, 'index'])->name('nilai.index');
        Route::get('nilai/cetak', [SiswaNilaiController::class, 'cetak'])->name('nilai.cetak');
        Route::get('nilai/export-excel', [SiswaNilaiController::class, 'exportExcel'])->name('nilai.export-excel');
    });

    // Route untuk Wali Kelas
    Route::middleware('role:walikelas')->prefix('walikelas')->name('walikelas.')->group(function () {
        Route::get('siswa', [WalikelasSiswaController::class, 'index'])->name('siswa.index');
        Route::get('siswa/{siswa}', [WalikelasSiswaController::class, 'show'])->name('siswa.show');
    });
});

// Redirect root ke dashboard atau login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});
