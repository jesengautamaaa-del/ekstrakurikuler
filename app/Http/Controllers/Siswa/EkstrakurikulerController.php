<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    /**
     * Menampilkan daftar ekstrakurikuler yang tersedia
     */
    public function index()
    {
        $user = auth()->user();

        // Ambil ekstrakurikuler yang sudah didaftar atau sudah jadi anggota
        $ekstrakurikuler_sudah_daftar = \App\Models\Pendaftaran::where('siswa_id', $user->id)
            ->pluck('ekstrakurikuler_id');

        $ekstrakurikuler = Ekstrakurikuler::where('is_active', true)
            ->where('status_pendaftaran', true)
            ->whereNotIn('id', $ekstrakurikuler_sudah_daftar)
            ->with(['pembina'])
            ->withCount('anggota')
            ->latest()
            ->paginate(12);

        return view('siswa.ekstrakurikuler.index', compact('ekstrakurikuler'));
    }

    /**
     * Menampilkan detail ekstrakurikuler
     */
    public function show(Ekstrakurikuler $ekstrakurikuler)
    {
        // Pastikan ekstrakurikuler aktif dan buka pendaftaran
        if (!$ekstrakurikuler->is_active || !$ekstrakurikuler->status_pendaftaran) {
            return redirect()->route('siswa.ekstrakurikuler.index')
                ->with('error', 'Ekstrakurikuler tidak tersedia.');
        }

        $ekstrakurikuler->load(['pembina']);

        // Cek apakah sudah mendaftar
        $user = auth()->user();
        $pendaftaran = \App\Models\Pendaftaran::where('siswa_id', $user->id)
            ->where('ekstrakurikuler_id', $ekstrakurikuler->id)
            ->first();

        // Cek apakah sudah jadi anggota
        $anggota = \App\Models\Anggota::where('siswa_id', $user->id)
            ->where('ekstrakurikuler_id', $ekstrakurikuler->id)
            ->where('status', 'active')
            ->first();

        return view('siswa.ekstrakurikuler.show', compact('ekstrakurikuler', 'pendaftaran', 'anggota'));
    }
}
