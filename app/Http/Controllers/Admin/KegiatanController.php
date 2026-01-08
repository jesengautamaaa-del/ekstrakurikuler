<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Menampilkan daftar semua kegiatan
     */
    public function index(Request $request)
    {
        $query = Kegiatan::with('ekstrakurikuler.pembina');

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

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $kegiatan = $query->orderBy('tanggal', 'desc')->paginate(15);

        $ekstrakurikuler_list = Ekstrakurikuler::where('is_active', true)
            ->pluck('nama', 'id');

        return view('admin.kegiatan.index', compact('kegiatan', 'ekstrakurikuler_list'));
    }

    /**
     * Menampilkan detail kegiatan
     */
    public function show(Kegiatan $kegiatan)
    {
        $kegiatan->load(['ekstrakurikuler.pembina', 'presensi.anggota.siswa']);

        return view('admin.kegiatan.show', compact('kegiatan'));
    }
}

