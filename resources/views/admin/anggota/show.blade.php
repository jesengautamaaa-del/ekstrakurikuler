@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.anggota.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Anggota
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Detail Anggota</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Data Siswa</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Nama</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $anggota->siswa->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">NIS</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $anggota->siswa->nomor_induk ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Kelas</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $anggota->siswa->kelas ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Data Ekstrakurikuler</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Nama</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $anggota->ekstrakurikuler->nama }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Pembina</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $anggota->ekstrakurikuler->pembina->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Status</dt>
                            <dd class="text-sm">
                                @if($anggota->status == 'active')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="mt-6">
                <p class="text-sm text-gray-500">Tanggal Bergabung: {{ $anggota->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

