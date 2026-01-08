<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApprovePendaftaranRequest;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Events\PendaftaranDisetujui;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan daftar pendaftaran untuk ekstrakurikuler yang dibina
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil ekstrakurikuler yang dibina
        $ekstrakurikuler_ids = Ekstrakurikuler::where('pembina_id', $user->id)
            ->pluck('id');

        $query = Pendaftaran::with(['siswa', 'ekstrakurikuler'])
            ->whereIn('ekstrakurikuler_id', $ekstrakurikuler_ids);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan ekstrakurikuler
        if ($request->filled('ekstrakurikuler_id')) {
            $query->where('ekstrakurikuler_id', $request->ekstrakurikuler_id);
        }

        $pendaftaran = $query->latest()->paginate(15);

        $ekstrakurikuler_list = Ekstrakurikuler::where('pembina_id', $user->id)
            ->where('is_active', true)
            ->pluck('nama', 'id');

        return view('pembina.pendaftaran.index', compact('pendaftaran', 'ekstrakurikuler_list'));
    }

    /**
     * Menampilkan detail pendaftaran
     */
    public function show(Pendaftaran $pendaftaran)
    {
        $user = auth()->user();

        // Pastikan pendaftaran adalah untuk ekstrakurikuler yang dibina
        if ($pendaftaran->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $pendaftaran->load(['siswa', 'ekstrakurikuler', 'disetujuiOleh']);

        return view('pembina.pendaftaran.show', compact('pendaftaran'));
    }

    /**
     * Menyetujui atau menolak pendaftaran
     */
    public function approve(ApprovePendaftaranRequest $request, Pendaftaran $pendaftaran)
    {
        $user = auth()->user();

        // Pastikan pendaftaran adalah untuk ekstrakurikuler yang dibina
        if ($pendaftaran->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        // Pastikan status masih pending
        if ($pendaftaran->status !== 'pending') {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        $data = $request->validated();

        DB::transaction(function () use ($pendaftaran, $data, $user) {
            // Update pendaftaran
            $pendaftaran->update([
                'status' => $data['status'],
                'catatan_pembina' => $data['catatan_pembina'] ?? null,
                'tanggal_disetujui' => now(),
                'disetujui_oleh' => $user->id,
            ]);

            // Jika disetujui, buat anggota baru
            if ($data['status'] === 'approved') {
                // Cek apakah sudah ada anggota
                $anggota_existing = Anggota::where('siswa_id', $pendaftaran->siswa_id)
                    ->where('ekstrakurikuler_id', $pendaftaran->ekstrakurikuler_id)
                    ->first();

                if (!$anggota_existing) {
                    Anggota::create([
                        'siswa_id' => $pendaftaran->siswa_id,
                        'ekstrakurikuler_id' => $pendaftaran->ekstrakurikuler_id,
                        'status' => 'active',
                        'tanggal_bergabung' => now(),
                    ]);
                }
            }
        });

        // Refresh pendaftaran untuk mendapatkan data terbaru
        $pendaftaran->refresh();

        // Dispatch event untuk notifikasi
        event(new PendaftaranDisetujui($pendaftaran, $data['status']));

        $status_text = $data['status'] === 'approved' ? 'disetujui' : 'ditolak';

        return redirect()->route('pembina.pendaftaran.index')
            ->with('success', "Pendaftaran berhasil {$status_text}.");
    }
}
