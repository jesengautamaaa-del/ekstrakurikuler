<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan daftar semua pendaftaran
     */
    public function index(Request $request)
    {
        $query = Pendaftaran::with(['siswa', 'ekstrakurikuler.pembina']);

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

        $pendaftaran = $query->latest()->paginate(15);

        $ekstrakurikuler_list = Ekstrakurikuler::where('is_active', true)
            ->pluck('nama', 'id');

        return view('admin.pendaftaran.index', compact('pendaftaran', 'ekstrakurikuler_list'));
    }

    /**
     * Menampilkan detail pendaftaran
     */
    public function show(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load(['siswa', 'ekstrakurikuler.pembina']);

        return view('admin.pendaftaran.show', compact('pendaftaran'));
    }
}

