@extends('layouts.app')

@section('title', 'Detail Ekstrakurikuler')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('pembina.ekstrakurikuler.index') }}" class="text-blue-600 hover:text-blue-900 text-sm">
                ← Kembali ke Daftar Ekstrakurikuler
            </a>
        </div>
        
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Detail Ekstrakurikuler: {{ $ekstrakurikuler->nama }}</h1>
            <a href="{{ route('pembina.ekstrakurikuler.edit', $ekstrakurikuler) }}" 
                class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Umum</h3>
                    <dl class="grid grid-cols-1 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nama</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->nama }}</dd>
                        </div>
                        @if($ekstrakurikuler->deskripsi)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->deskripsi }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Pembina</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->pembina->name }}</dd>
                        </div>
                        @if($ekstrakurikuler->hari)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Hari</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->hari }}</dd>
                        </div>
                        @endif
                        @if($ekstrakurikuler->jam_mulai && $ekstrakurikuler->jam_selesai)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Waktu</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($ekstrakurikuler->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($ekstrakurikuler->jam_selesai)->format('H:i') }}
                            </dd>
                        </div>
                        @endif
                        @if($ekstrakurikuler->tempat)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tempat</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->tempat }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Kuota Maksimal</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $ekstrakurikuler->kuota_maksimal == 0 ? 'Tidak terbatas' : $ekstrakurikuler->kuota_maksimal }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status Pendaftaran</dt>
                            <dd class="mt-1">
                                @if($ekstrakurikuler->status_pendaftaran)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Buka</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tutup</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                @if($ekstrakurikuler->is_active)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Anggota ({{ $ekstrakurikuler->anggota->count() }})</h3>
                    @if($ekstrakurikuler->anggota->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($ekstrakurikuler->anggota as $anggota)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $anggota->siswa->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $anggota->siswa->nomor_induk ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $anggota->siswa->kelas ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($anggota->status == 'active')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Nonaktif</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-sm text-gray-500">Belum ada anggota</p>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik</h3>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Total Anggota</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $ekstrakurikuler->anggota->count() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Total Kegiatan</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $ekstrakurikuler->kegiatan->count() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Pendaftaran Pending</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $ekstrakurikuler->pendaftaran->where('status', 'pending')->count() }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
                    <div class="space-y-2">
                        <a href="{{ route('pembina.pendaftaran.index') }}" 
                            class="block w-full text-center bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Kelola Pendaftaran
                        </a>
                        <a href="{{ route('pembina.anggota.index') }}" 
                            class="block w-full text-center bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Kelola Anggota
                        </a>
                        <a href="{{ route('pembina.kegiatan.index') }}" 
                            class="block w-full text-center bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                            Kelola Kegiatan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

