@extends('layouts.app')

@section('title', 'Ekstrakurikuler Saya')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Ekstrakurikuler Saya</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($ekstrakurikuler as $eks)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $eks->nama }}</h3>
                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($eks->deskripsi ?? '', 100) }}</p>
                
                <dl class="space-y-2 mb-4">
                    @if($eks->hari)
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Hari:</dt>
                        <dd class="text-sm text-gray-900">{{ $eks->hari }}</dd>
                    </div>
                    @endif
                    @if($eks->jam)
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Jam:</dt>
                        <dd class="text-sm text-gray-900">{{ $eks->jam }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Anggota:</dt>
                        <dd class="text-sm text-gray-900">
                            {{ $eks->anggota_count ?? 0 }} / {{ $eks->kuota_maksimal == 0 ? '∞' : $eks->kuota_maksimal }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Kegiatan:</dt>
                        <dd class="text-sm text-gray-900">{{ $eks->kegiatan_count ?? 0 }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Pendaftaran:</dt>
                        <dd class="text-sm text-gray-900">{{ $eks->pendaftaran_count ?? 0 }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Status Pendaftaran:</dt>
                        <dd class="text-sm">
                            @if($eks->status_pendaftaran)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Buka</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tutup</span>
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Status:</dt>
                        <dd class="text-sm">
                            @if($eks->is_active)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                            @endif
                        </dd>
                    </div>
                </dl>
                
                <div class="mt-4 flex space-x-2">
                    <a href="{{ route('pembina.ekstrakurikuler.show', $eks) }}" 
                        class="flex-1 text-center bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Detail
                    </a>
                    <a href="{{ route('pembina.ekstrakurikuler.edit', $eks) }}" 
                        class="flex-1 text-center bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Anda belum memiliki ekstrakurikuler</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection


