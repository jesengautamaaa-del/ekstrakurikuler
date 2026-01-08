<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Presensi;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Menampilkan daftar kegiatan untuk ekstrakurikuler yang diikuti
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil ekstrakurikuler yang diikuti siswa
        $ekstrakurikuler_ids = $user->anggota()
            ->where('status', 'active')
            ->pluck('ekstrakurikuler_id');

        $query = Kegiatan::with('ekstrakurikuler')
            ->whereIn('ekstrakurikuler_id', $ekstrakurikuler_ids);

        // Filter berdasarkan ekstrakurikuler
        if ($request->filled('ekstrakurikuler_id')) {
            $query->where('ekstrakurikuler_id', $request->ekstrakurikuler_id);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari')) {
            $query->where('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->where('tanggal', '<=', $request->tanggal_sampai);
        }

        $kegiatan = $query->orderBy('tanggal', 'desc')->paginate(15);

        $ekstrakurikuler_list = $user->anggota()
            ->with('ekstrakurikuler')
            ->where('status', 'active')
            ->get()
            ->pluck('ekstrakurikuler.nama', 'ekstrakurikuler.id');

        return view('siswa.kegiatan.index', compact('kegiatan', 'ekstrakurikuler_list'));
    }

    /**
     * Menampilkan detail kegiatan
     */
    public function show(Kegiatan $kegiatan)
    {
        $user = auth()->user();

        // Pastikan siswa adalah anggota ekstrakurikuler
        $is_anggota = $user->anggota()
            ->where('ekstrakurikuler_id', $kegiatan->ekstrakurikuler_id)
            ->where('status', 'active')
            ->exists();

        if (!$is_anggota) {
            abort(403);
        }

        // Ambil presensi siswa untuk kegiatan ini
        $presensi = Presensi::where('kegiatan_id', $kegiatan->id)
            ->where('siswa_id', $user->id)
            ->first();

        return view('siswa.kegiatan.show', compact('kegiatan', 'presensi'));
    }
}
