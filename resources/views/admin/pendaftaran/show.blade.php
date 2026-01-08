@extends('layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.pendaftaran.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Pendaftaran
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Detail Pendaftaran</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Data Siswa</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Nama</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $pendaftaran->siswa->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">NIS</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $pendaftaran->siswa->nomor_induk ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Kelas</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $pendaftaran->siswa->kelas ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Data Ekstrakurikuler</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Nama</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $pendaftaran->ekstrakurikuler->nama }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Pembina</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $pendaftaran->ekstrakurikuler->pembina->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Status</dt>
                            <dd class="text-sm">
                                @if($pendaftaran->status == 'pending')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                @elseif($pendaftaran->status == 'approved')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Disetujui</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Alasan Pendaftaran</h2>
                <p class="text-sm text-gray-700 bg-gray-50 p-4 rounded">{{ $pendaftaran->alasan ?? '-' }}</p>
            </div>

            @if($pendaftaran->catatan)
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Catatan</h2>
                <p class="text-sm text-gray-700 bg-gray-50 p-4 rounded">{{ $pendaftaran->catatan }}</p>
            </div>
            @endif

            <div>
                <p class="text-sm text-gray-500">Tanggal Pendaftaran: {{ $pendaftaran->tanggal_pendaftaran->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

