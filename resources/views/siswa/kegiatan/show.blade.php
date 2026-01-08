@extends('layouts.app')

@section('title', 'Detail Kegiatan')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('siswa.kegiatan.index') }}" 
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Absensi
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex justify-between items-start mb-6">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $kegiatan->judul }}</h1>
                    <p class="text-sm text-gray-500">Ekstrakurikuler: <span class="font-semibold text-gray-700">{{ $kegiatan->ekstrakurikuler->nama }}</span></p>
                </div>
                <span class="ml-4 px-4 py-2 text-sm font-semibold rounded-full 
                    @if($kegiatan->tipe == 'latihan') bg-blue-100 text-blue-800
                    @elseif($kegiatan->tipe == 'kompetisi') bg-purple-100 text-purple-800
                    @elseif($kegiatan->tipe == 'event') bg-green-100 text-green-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst($kegiatan->tipe) }}
                </span>
            </div>

            @if($kegiatan->deskripsi)
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h2>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $kegiatan->deskripsi }}</p>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kegiatan</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Tanggal</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->tanggal->format('d F Y') }}</dd>
                        </div>
                        @if($kegiatan->jam_mulai && $kegiatan->jam_selesai)
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Waktu</dt>
                            <dd class="text-sm text-gray-900 font-medium">
                                {{ \Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i') }}
                            </dd>
                        </div>
                        @endif
                        @if($kegiatan->tempat)
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Tempat</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->tempat }}</dd>
                        </div>
                        @endif
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Wajib Hadir</dt>
                            <dd class="text-sm font-medium">
                                @if($kegiatan->wajib_hadir)
                                    <span class="text-red-600">Ya</span>
                                @else
                                    <span class="text-gray-600">Tidak</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Presensi</h2>
                    @if($presensi)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600">Status:</span>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                @if($presensi->status == 'hadir') bg-green-100 text-green-800
                                @elseif($presensi->status == 'izin') bg-yellow-100 text-yellow-800
                                @elseif($presensi->status == 'sakit') bg-orange-100 text-orange-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($presensi->status) }}
                            </span>
                        </div>
                        @if($presensi->keterangan)
                        <p class="text-sm text-gray-700 mt-2">
                            <span class="font-medium">Keterangan:</span> {{ $presensi->keterangan }}
                        </p>
                        @endif
                        <p class="text-xs text-gray-500 mt-2">
                            Dicatat pada: {{ $presensi->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    @else
                    <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                        <p class="text-sm text-yellow-800">
                            <span class="font-medium">Belum ada presensi</span><br>
                            Presensi akan dicatat oleh pembina setelah kegiatan selesai.
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Dibuat oleh: {{ $kegiatan->creator->name ?? 'Sistem' }}</span>
                    <span>Dibuat pada: {{ $kegiatan->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



