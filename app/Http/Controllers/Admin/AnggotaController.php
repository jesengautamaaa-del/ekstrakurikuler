<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * Menampilkan daftar semua anggota
     */
    public function index(Request $request)
    {
        $query = Anggota::with(['siswa', 'ekstrakurikuler.pembina']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan ekstrakurikuler
        if ($request->filled('ekstrakurikuler_id')) {
            $query->where('ekstrakurikuler_id', $request->ekstrakurikuler_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('siswa', function($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                       ->orWhere('nomor_induk', 'like', "%{$search}%");
                });
            });
        }

        $anggota = $query->latest()->paginate(15);

        $ekstrakurikuler_list = Ekstrakurikuler::where('is_active', true)
            ->pluck('nama', 'id');

        return view('admin.anggota.index', compact('anggota', 'ekstrakurikuler_list'));
    }

    /**
     * Menampilkan detail anggota
     */
    public function show(Anggota $anggota)
    {
        $anggota->load(['siswa', 'ekstrakurikuler.pembina']);

        return view('admin.anggota.show', compact('anggota'));
    }
}

