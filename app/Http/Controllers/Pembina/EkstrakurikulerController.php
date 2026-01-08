<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEkstrakurikulerRequest;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    /**
     * Menampilkan daftar ekstrakurikuler yang dibina
     */
    public function index()
    {
        $user = auth()->user();

        $ekstrakurikuler = Ekstrakurikuler::where('pembina_id', $user->id)
            ->withCount(['anggota', 'kegiatan', 'pendaftaran'])
            ->latest()
            ->get();

        return view('pembina.ekstrakurikuler.index', compact('ekstrakurikuler'));
    }

    /**
     * Menampilkan detail ekstrakurikuler
     */
    public function show(Ekstrakurikuler $ekstrakurikuler)
    {
        $user = auth()->user();

        // Pastikan ekstrakurikuler adalah milik pembina
        if ($ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $ekstrakurikuler->load(['pembina', 'anggota.siswa', 'kegiatan', 'pendaftaran.siswa']);

        return view('pembina.ekstrakurikuler.show', compact('ekstrakurikuler'));
    }

    /**
     * Menampilkan form edit ekstrakurikuler
     */
    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        $user = auth()->user();

        // Pastikan ekstrakurikuler adalah milik pembina
        if ($ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        return view('pembina.ekstrakurikuler.edit', compact('ekstrakurikuler'));
    }

    /**
     * Update ekstrakurikuler
     */
    public function update(UpdateEkstrakurikulerRequest $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $user = auth()->user();

        // Pastikan ekstrakurikuler adalah milik pembina
        if ($ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        // Pembina hanya bisa mengubah field tertentu, tidak bisa mengubah pembina_id
        $data = $request->validated();
        unset($data['pembina_id']); // Pembina tidak bisa mengubah pembina

        $ekstrakurikuler->update($data);

        return redirect()->route('pembina.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }
}
