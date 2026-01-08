<?php

namespace App\Http\Controllers\Walikelas;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Daftar siswa di kelas wali yang login
     */
    public function index(Request $request)
    {
        $wali = auth()->user();

        $query = User::where('role', 'siswa')
            ->where('is_active', true);

        // Jika wali kelas memiliki atribut kelas, filter default ke kelas tersebut
        if (!empty($wali->kelas)) {
            $query->where('kelas', $wali->kelas);
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($x) use ($q) {
                $x->where('name', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%")
                  ->orWhere('nomor_induk', 'like', "%$q%");
            });
        }

        $siswa = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('walikelas.siswa.index', compact('siswa'));
    }

    /**
     * Detail siswa + daftar ekskul yang diikuti
     */
    public function show(User $siswa)
    {
        // Batasi hanya siswa
        if ($siswa->role !== 'siswa') {
            abort(404);
        }

        $wali = auth()->user();
        // Opsional: Wali hanya boleh akses siswa di kelasnya (jika wali punya kelas)
        if (!empty($wali->kelas) && $siswa->kelas !== $wali->kelas) {
            abort(403);
        }

        $siswa->load('anggota.ekstrakurikuler');

        $anggotaAktif = Anggota::with('ekstrakurikuler')
            ->where('siswa_id', $siswa->id)
            ->where('status', 'active')
            ->get();

        return view('walikelas.siswa.show', compact('siswa', 'anggotaAktif'));
    }
}

