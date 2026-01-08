<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePendaftaranRequest;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan daftar ekstrakurikuler yang tersedia untuk pendaftaran
     */
    public function index()
    {
        $user = auth()->user();

        // Ambil ekstrakurikuler yang sudah didaftar atau sudah jadi anggota
        $ekstrakurikuler_sudah_daftar = Pendaftaran::where('siswa_id', $user->id)
            ->pluck('ekstrakurikuler_id');

        $ekstrakurikuler = Ekstrakurikuler::where('is_active', true)
            ->where('status_pendaftaran', true)
            ->whereNotIn('id', $ekstrakurikuler_sudah_daftar)
            ->with('pembina')
            ->latest()
            ->paginate(12);

        return view('siswa.pendaftaran.index', compact('ekstrakurikuler'));
    }

    /**
     * Menampilkan form pendaftaran
     */
    public function create(Ekstrakurikuler $ekstrakurikuler)
    {
        $user = auth()->user();

        // Validasi: cek apakah ekstrakurikuler aktif dan buka pendaftaran
        if (!$ekstrakurikuler->is_active || !$ekstrakurikuler->status_pendaftaran) {
            return redirect()->route('siswa.pendaftaran.index')
                ->with('error', 'Ekstrakurikuler tidak menerima pendaftaran saat ini.');
        }

        // Cek apakah sudah pernah mendaftar
        $pendaftaran_existing = Pendaftaran::where('siswa_id', $user->id)
            ->where('ekstrakurikuler_id', $ekstrakurikuler->id)
            ->first();

        if ($pendaftaran_existing) {
            return redirect()->route('siswa.pendaftaran.status')
                ->with('error', 'Anda sudah mendaftar ke ekstrakurikuler ini.');
        }

        // Cek kuota
        if ($ekstrakurikuler->isKuotaPenuh()) {
            return redirect()->route('siswa.pendaftaran.index')
                ->with('error', 'Ekstrakurikuler ini sudah penuh.');
        }

        return view('siswa.pendaftaran.create', compact('ekstrakurikuler'));
    }

    /**
     * Menyimpan pendaftaran baru
     */
    public function store(StorePendaftaranRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();

        // Validasi tambahan: cek apakah sudah pernah mendaftar
        $pendaftaran_existing = Pendaftaran::where('siswa_id', $user->id)
            ->where('ekstrakurikuler_id', $data['ekstrakurikuler_id'])
            ->first();

        if ($pendaftaran_existing) {
            return back()->with('error', 'Anda sudah mendaftar ke ekstrakurikuler ini.');
        }

        // Cek kuota
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($data['ekstrakurikuler_id']);
        if ($ekstrakurikuler->isKuotaPenuh()) {
            return back()->with('error', 'Ekstrakurikuler ini sudah penuh.');
        }

        $data['siswa_id'] = $user->id;
        $data['tanggal_pendaftaran'] = now();

        Pendaftaran::create($data);

        return redirect()->route('siswa.pendaftaran.status')
            ->with('success', 'Pendaftaran berhasil dikirim. Menunggu persetujuan pembina.');
    }

    /**
     * Menampilkan status pendaftaran siswa
     */
    public function status()
    {
        $user = auth()->user();

        $pendaftaran = Pendaftaran::with(['ekstrakurikuler', 'ekstrakurikuler.pembina'])
            ->where('siswa_id', $user->id)
            ->latest()
            ->get();

        return view('siswa.pendaftaran.status', compact('pendaftaran'));
    }

    /**
     * Menampilkan detail pendaftaran
     */
    public function show(Pendaftaran $pendaftaran)
    {
        // Pastikan user hanya bisa melihat pendaftaran miliknya
        if ($pendaftaran->siswa_id !== auth()->id()) {
            abort(403);
        }

        $pendaftaran->load(['ekstrakurikuler', 'ekstrakurikuler.pembina', 'disetujuiOleh']);

        return view('siswa.pendaftaran.show', compact('pendaftaran'));
    }
}
