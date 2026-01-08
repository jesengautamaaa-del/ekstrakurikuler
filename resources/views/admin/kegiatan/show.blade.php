@extends('layouts.app')

@section('title', 'Detail Kegiatan')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.kegiatan.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Kegiatan
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $kegiatan->nama }}</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Ekstrakurikuler</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->ekstrakurikuler->nama }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Pembina</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->ekstrakurikuler->pembina->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Tanggal</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->tanggal->format('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Waktu</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->waktu }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Lokasi</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->lokasi ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            @if($kegiatan->deskripsi)
            <div class="mt-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h2>
                <p class="text-sm text-gray-700">{{ $kegiatan->deskripsi }}</p>
            </div>
            @endif
        </div>

        @if($kegiatan->presensi->isNotEmpty())
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Presensi</h2>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($kegiatan->presensi as $presensi)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $presensi->anggota->siswa->name }}</td>
                        <td class="px-6 py-4">
                            @if($presensi->status == 'hadir')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Hadir</span>
                            @elseif($presensi->status == 'izin')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Izin</span>
                            @elseif($presensi->status == 'sakit')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Sakit</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Alpha</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection

