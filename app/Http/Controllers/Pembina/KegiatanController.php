<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKegiatanRequest;
use App\Models\Ekstrakurikuler;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Menampilkan daftar kegiatan untuk ekstrakurikuler yang dibina
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil ekstrakurikuler yang dibina
        $ekstrakurikuler_ids = Ekstrakurikuler::where('pembina_id', $user->id)
            ->pluck('id');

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

        $ekstrakurikuler_list = Ekstrakurikuler::where('pembina_id', $user->id)
            ->where('is_active', true)
            ->pluck('nama', 'id');

        return view('pembina.kegiatan.index', compact('kegiatan', 'ekstrakurikuler_list'));
    }

    /**
     * Menampilkan form tambah kegiatan
     */
    public function create()
    {
        $user = auth()->user();

        $ekstrakurikuler_list = Ekstrakurikuler::where('pembina_id', $user->id)
            ->where('is_active', true)
            ->pluck('nama', 'id');

        return view('pembina.kegiatan.create', compact('ekstrakurikuler_list'));
    }

    /**
     * Menyimpan kegiatan baru
     */
    public function store(StoreKegiatanRequest $request)
    {
        $user = auth()->user();

        // Validasi: pastikan ekstrakurikuler adalah milik pembina
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($request->ekstrakurikuler_id);
        if ($ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $data = $request->validated();
        $data['created_by'] = $user->id;

        Kegiatan::create($data);

        return redirect()->route('pembina.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kegiatan
     */
    public function show(Kegiatan $kegiatan)
    {
        $user = auth()->user();

        // Pastikan kegiatan adalah untuk ekstrakurikuler yang dibina
        if ($kegiatan->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $kegiatan->load(['ekstrakurikuler', 'presensi.siswa']);

        $anggota = $kegiatan->ekstrakurikuler->anggota()
            ->with('siswa')
            ->where('status', 'active')
            ->get();

        return view('pembina.kegiatan.show', compact('kegiatan', 'anggota'));
    }

    /**
     * Hapus kegiatan
     */
    public function destroy(Kegiatan $kegiatan)
    {
        $user = auth()->user();

        // Pastikan kegiatan adalah untuk ekstrakurikuler yang dibina
        if ($kegiatan->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $kegiatan->delete();

        return redirect()->route('pembina.kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }
}
