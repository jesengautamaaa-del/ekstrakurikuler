@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<div class="py-6">
    <div class="max-w-5xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('pembina.anggota.index') }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Anggota
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start gap-4">
                <div class="flex-1">
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ $anggota->siswa->name ?? 'Detail Anggota' }}
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Ekstrakurikuler:
                        <span class="font-semibold text-gray-700">{{ $anggota->ekstrakurikuler->nama ?? '-' }}</span>
                    </p>
                    @if($anggota->siswa?->email)
                        <p class="text-sm text-gray-500">Email: <span class="text-gray-700">{{ $anggota->siswa->email }}</span></p>
                    @endif
                </div>
                <div class="shrink-0">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                        @if($anggota->status === 'active') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ $anggota->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Keanggotaan</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Tanggal Bergabung</dt>
                            <dd class="text-sm text-gray-900 font-medium">
                                {{ $anggota->tanggal_bergabung ? $anggota->tanggal_bergabung->format('d/m/Y') : '-' }}
                            </dd>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Tanggal Keluar</dt>
                            <dd class="text-sm text-gray-900 font-medium">
                                {{ $anggota->tanggal_keluar ? $anggota->tanggal_keluar->format('d/m/Y') : '-' }}
                            </dd>
                        </div>
                        <div class="py-2">
                            <dt class="text-sm text-gray-500 mb-1">Alasan Keluar</dt>
                            <dd class="text-sm text-gray-900 whitespace-pre-wrap">
                                {{ $anggota->alasan_keluar ?: '-' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan</h2>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-700">
                            Halaman ini menampilkan 10 presensi terakhir untuk anggota ini pada ekstrakurikuler yang sama.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Presensi Terakhir</h2>
            </div>

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kegiatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Absen</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($presensi as $p)
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ $p->kegiatan->judul ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $p->kegiatan?->tanggal ? $p->kegiatan->tanggal->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if($p->status === 'hadir') bg-green-100 text-green-800
                                @elseif($p->status === 'izin') bg-yellow-100 text-yellow-800
                                @elseif($p->status === 'sakit') bg-orange-100 text-orange-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                            @if($p->keterangan)
                                <div class="text-xs text-gray-500 mt-1">{{ $p->keterangan }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ ($p->waktu_absen ?? $p->created_at)?->format('d/m/Y H:i') ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                            Belum ada data presensi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

