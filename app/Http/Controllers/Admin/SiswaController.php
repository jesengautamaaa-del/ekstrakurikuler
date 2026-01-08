<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Menampilkan daftar semua siswa
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa');

        // Filter berdasarkan kelas
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // Filter berdasarkan jurusan
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        // Filter berdasarkan status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nomor_induk', 'like', "%{$search}%");
            });
        }

        $siswa = $query->with('rombel')->latest()->paginate(15);

        // Ambil daftar kelas dan jurusan untuk filter
        $kelas_list = User::where('role', 'siswa')
            ->whereNotNull('kelas')
            ->distinct()
            ->pluck('kelas')
            ->sort()
            ->values();

        $jurusan_list = User::where('role', 'siswa')
            ->whereNotNull('jurusan')
            ->distinct()
            ->pluck('jurusan')
            ->sort()
            ->values();

        return view('admin.siswa.index', compact('siswa', 'kelas_list', 'jurusan_list'));
    }

    /**
     * Menampilkan detail siswa
     */
    public function show(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(404);
        }

        $siswa->load(['anggota.ekstrakurikuler.pembina', 'nilai.ekstrakurikuler', 'rombel']);

        $anggotaAktif = $siswa->anggota()->where('status', 'active')
            ->with('ekstrakurikuler.pembina')
            ->get();

        $nilai = $siswa->nilai()
            ->with('ekstrakurikuler.pembina')
            ->latest()
            ->get()
            ->groupBy('semester');

        return view('admin.siswa.show', compact('siswa', 'anggotaAktif', 'nilai'));
    }
}

