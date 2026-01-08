<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePresensiRequest;
use App\Models\Kegiatan;
use App\Models\Presensi;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    /**
     * Menampilkan form presensi untuk kegiatan
     */
    public function create(Kegiatan $kegiatan)
    {
        $user = auth()->user();

        // Pastikan kegiatan adalah untuk ekstrakurikuler yang dibina
        if ($kegiatan->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        // Ambil anggota aktif ekstrakurikuler
        $anggota = $kegiatan->ekstrakurikuler->anggota()
            ->with('siswa')
            ->where('status', 'active')
            ->get();

        // Ambil presensi yang sudah ada
        $presensi_existing = Presensi::where('kegiatan_id', $kegiatan->id)
            ->pluck('status', 'siswa_id')
            ->toArray();

        return view('pembina.presensi.create', compact('kegiatan', 'anggota', 'presensi_existing'));
    }

    /**
     * Menyimpan presensi
     */
    public function store(StorePresensiRequest $request, Kegiatan $kegiatan)
    {
        $user = auth()->user();

        // Pastikan kegiatan adalah untuk ekstrakurikuler yang dibina
        if ($kegiatan->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $data = $request->validated();

        // Hapus presensi lama jika ada
        Presensi::where('kegiatan_id', $kegiatan->id)->delete();

        // Simpan presensi baru
        foreach ($data['siswa_id'] as $index => $siswa_id) {
            Presensi::create([
                'kegiatan_id' => $kegiatan->id,
                'siswa_id' => $siswa_id,
                'status' => $data['status'][$index],
                'keterangan' => $data['keterangan'][$index] ?? null,
                'waktu_absen' => now(),
                'dilaporkan_oleh' => $user->id,
            ]);
        }

        return redirect()->route('pembina.kegiatan.show', $kegiatan)
            ->with('success', 'Presensi berhasil disimpan.');
    }
}
