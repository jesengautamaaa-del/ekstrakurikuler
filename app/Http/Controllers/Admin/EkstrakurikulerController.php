<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEkstrakurikulerRequest;
use App\Http\Requests\UpdateEkstrakurikulerRequest;
use App\Models\Ekstrakurikuler;
use App\Models\User;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    /**
     * Menampilkan daftar semua ekstrakurikuler
     */
    public function index(Request $request)
    {
        $query = Ekstrakurikuler::with('pembina');

        // Filter berdasarkan status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $ekstrakurikuler = $query->latest()->paginate(15);

        return view('admin.ekstrakurikuler.index', compact('ekstrakurikuler'));
    }

    /**
     * Menampilkan form tambah ekstrakurikuler
     */
    public function create()
    {
        $pembina_list = User::where('role', 'pembina')->where('is_active', true)->pluck('name', 'id');
        
        return view('admin.ekstrakurikuler.create', compact('pembina_list'));
    }

    /**
     * Menyimpan ekstrakurikuler baru
     */
    public function store(StoreEkstrakurikulerRequest $request)
    {
        Ekstrakurikuler::create($request->validated());

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail ekstrakurikuler
     */
    public function show(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->load(['pembina', 'anggota.siswa', 'kegiatan']);
        
        return view('admin.ekstrakurikuler.show', compact('ekstrakurikuler'));
    }

    /**
     * Menampilkan form edit ekstrakurikuler
     */
    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        $pembina_list = User::where('role', 'pembina')->where('is_active', true)->pluck('name', 'id');
        
        return view('admin.ekstrakurikuler.edit', compact('ekstrakurikuler', 'pembina_list'));
    }

    /**
     * Update ekstrakurikuler
     */
    public function update(UpdateEkstrakurikulerRequest $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->update($request->validated());

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }

    /**
     * Hapus ekstrakurikuler
     */
    public function destroy(Ekstrakurikuler $ekstrakurikuler)
    {
        // Prevent delete if has related data
        if ($ekstrakurikuler->anggota()->count() > 0) {
            return back()->with('error', 'Ekstrakurikuler tidak dapat dihapus karena memiliki anggota.');
        }

        $ekstrakurikuler->delete();

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }
}
