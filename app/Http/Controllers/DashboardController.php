<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Presensi;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard berdasarkan role user
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isPembina()) {
            return $this->pembinaDashboard($user);
        } elseif ($user->isSiswa()) {
            return $this->siswaDashboard($user);
        } elseif ($user->isWalikelas()) {
            return $this->walikelasDashboard($user);
        }

        abort(403);
    }

    /**
     * Dashboard untuk Admin
     */
    private function adminDashboard()
    {
        $stats = [
            'total_users' => User::where('is_active', true)->count(),
            'total_admin' => User::where('role', 'admin')->where('is_active', true)->count(),
            'total_pembina' => User::where('role', 'pembina')->where('is_active', true)->count(),
            'total_siswa' => User::where('role', 'siswa')->where('is_active', true)->count(),
            'total_ekstrakurikuler' => Ekstrakurikuler::where('is_active', true)->count(),
            'total_pendaftaran_pending' => Pendaftaran::where('status', 'pending')->count(),
            'total_anggota' => Anggota::where('status', 'active')->count(),
        ];

        $pendaftaran_terbaru = Pendaftaran::with(['siswa', 'ekstrakurikuler'])
            ->latest()
            ->limit(10)
            ->get();

        $ekstrakurikuler_populer = Ekstrakurikuler::withCount('anggota')
            ->where('is_active', true)
            ->orderBy('anggota_count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'pendaftaran_terbaru', 'ekstrakurikuler_populer'));
    }

    /**
     * Dashboard untuk Pembina
     */
    private function pembinaDashboard($user)
    {
        $ekstrakurikuler = Ekstrakurikuler::where('pembina_id', $user->id)
            ->where('is_active', true)
            ->get();

        $stats = [
            'total_ekstrakurikuler' => $ekstrakurikuler->count(),
            'total_pendaftaran_pending' => Pendaftaran::whereIn('ekstrakurikuler_id', $ekstrakurikuler->pluck('id'))
                ->where('status', 'pending')
                ->count(),
            'total_anggota' => Anggota::whereIn('ekstrakurikuler_id', $ekstrakurikuler->pluck('id'))
                ->where('status', 'active')
                ->count(),
            'total_kegiatan_bulan_ini' => Kegiatan::whereIn('ekstrakurikuler_id', $ekstrakurikuler->pluck('id'))
                ->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->count(),
        ];

        $pendaftaran_pending = Pendaftaran::with(['siswa', 'ekstrakurikuler'])
            ->whereIn('ekstrakurikuler_id', $ekstrakurikuler->pluck('id'))
            ->where('status', 'pending')
            ->latest()
            ->limit(10)
            ->get();

        $kegiatan_terdekat = Kegiatan::with('ekstrakurikuler')
            ->whereIn('ekstrakurikuler_id', $ekstrakurikuler->pluck('id'))
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->limit(5)
            ->get();

        return view('dashboard.pembina', compact('stats', 'pendaftaran_pending', 'kegiatan_terdekat', 'ekstrakurikuler'));
    }

    /**
     * Dashboard untuk Siswa
     */
    private function siswaDashboard($user)
    {
        $pendaftaran = Pendaftaran::with('ekstrakurikuler')
            ->where('siswa_id', $user->id)
            ->latest()
            ->get();

        $anggota = Anggota::with('ekstrakurikuler')
            ->where('siswa_id', $user->id)
            ->where('status', 'active')
            ->get();

        $stats = [
            'total_pendaftaran' => $pendaftaran->count(),
            'pendaftaran_pending' => $pendaftaran->where('status', 'pending')->count(),
            'pendaftaran_disetujui' => $pendaftaran->where('status', 'approved')->count(),
            'total_ekstrakurikuler_diikuti' => $anggota->count(),
        ];

        $kegiatan_terdekat = Kegiatan::with('ekstrakurikuler')
            ->whereIn('ekstrakurikuler_id', $anggota->pluck('ekstrakurikuler_id'))
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->limit(5)
            ->get();

        $ekstrakurikuler_tersedia = Ekstrakurikuler::where('is_active', true)
            ->where('status_pendaftaran', true)
            ->whereNotIn('id', $anggota->pluck('ekstrakurikuler_id'))
            ->whereNotIn('id', $pendaftaran->where('status', 'pending')->pluck('ekstrakurikuler_id'))
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.siswa', compact('stats', 'pendaftaran', 'anggota', 'kegiatan_terdekat', 'ekstrakurikuler_tersedia'));
    }

    /**
     * Dashboard untuk Wali Kelas
     */
    private function walikelasDashboard($user)
    {
        $query = User::where('role', 'siswa')
            ->where('is_active', true);

        // Filter berdasarkan kelas wali jika ada
        if (!empty($user->kelas)) {
            $query->where('kelas', $user->kelas);
        }

        $siswa = $query->get();

        // Ambil semua ekskul yang diikuti siswa di kelas ini
        $siswaIds = $siswa->pluck('id');
        $anggota = Anggota::with(['ekstrakurikuler', 'siswa'])
            ->whereIn('siswa_id', $siswaIds)
            ->where('status', 'active')
            ->get();

        // Statistik
        $stats = [
            'total_siswa' => $siswa->count(),
            'total_siswa_ikut_ekskul' => $anggota->pluck('siswa_id')->unique()->count(),
            'total_ekskul_diikuti' => $anggota->pluck('ekstrakurikuler_id')->unique()->count(),
        ];

        // Ekskul yang diikuti siswa di kelas ini (grouped)
        $ekskulSiswa = $anggota->groupBy('ekstrakurikuler_id')->map(function ($items) {
            return [
                'ekstrakurikuler' => $items->first()->ekstrakurikuler,
                'jumlah_siswa' => $items->count(),
                'siswa' => $items->pluck('siswa'),
            ];
        });

        return view('dashboard.walikelas', compact('stats', 'siswa', 'ekskulSiswa'));
    }
}
