<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * Menampilkan daftar anggota untuk ekstrakurikuler yang dibina
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil ekstrakurikuler yang dibina
        $ekstrakurikuler_ids = Ekstrakurikuler::where('pembina_id', $user->id)
            ->pluck('id');

        $query = Anggota::with(['siswa', 'ekstrakurikuler'])
            ->whereIn('ekstrakurikuler_id', $ekstrakurikuler_ids);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan ekstrakurikuler
        if ($request->filled('ekstrakurikuler_id')) {
            $query->where('ekstrakurikuler_id', $request->ekstrakurikuler_id);
        }

        $anggota = $query->latest()->paginate(15);

        $ekstrakurikuler_list = Ekstrakurikuler::where('pembina_id', $user->id)
            ->where('is_active', true)
            ->pluck('nama', 'id');

        return view('pembina.anggota.index', compact('anggota', 'ekstrakurikuler_list'));
    }

    /**
     * Menampilkan detail anggota
     */
    public function show(Anggota $anggota)
    {
        $user = auth()->user();

        // Pastikan anggota adalah dari ekstrakurikuler yang dibina
        if ($anggota->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $anggota->load(['siswa', 'ekstrakurikuler']);

        // Ambil presensi anggota
        $presensi = \App\Models\Presensi::with('kegiatan')
            ->where('siswa_id', $anggota->siswa_id)
            ->whereHas('kegiatan', function($q) use ($anggota) {
                $q->where('ekstrakurikuler_id', $anggota->ekstrakurikuler_id);
            })
            ->latest()
            ->limit(10)
            ->get();

        return view('pembina.anggota.show', compact('anggota', 'presensi'));
    }

    /**
     * Nonaktifkan anggota
     */
    public function deactivate(Anggota $anggota, Request $request)
    {
        $user = auth()->user();

        // Pastikan anggota adalah dari ekstrakurikuler yang dibina
        if ($anggota->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'alasan_keluar' => ['nullable', 'string', 'max:1000'],
        ]);

        $anggota->update([
            'status' => 'nonactive',
            'tanggal_keluar' => now(),
            'alasan_keluar' => $request->alasan_keluar,
        ]);

        return redirect()->route('pembina.anggota.index')
            ->with('success', 'Anggota berhasil dinonaktifkan.');
    }
}
