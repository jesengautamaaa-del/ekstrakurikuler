@extends('layouts.app')

@section('title', 'Daftar Ekstrakurikuler')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Daftar Ekstrakurikuler Tersedia</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($ekstrakurikuler as $eks)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $eks->nama }}</h3>
                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($eks->deskripsi ?? '', 100) }}</p>
                
                <dl class="space-y-2 mb-4">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Instruktur:</dt>
                        <dd class="text-sm text-gray-900">{{ $eks->pembina->name }}</dd>
                    </div>
                    @if($eks->hari)
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Hari:</dt>
                        <dd class="text-sm text-gray-900">{{ $eks->hari }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Kuota:</dt>
                        <dd class="text-sm text-gray-900">
                            {{ $eks->jumlahAnggotaAktif() }} / {{ $eks->kuota_maksimal == 0 ? '∞' : $eks->kuota_maksimal }}
                        </dd>
                    </div>
                </dl>
                
                <div class="mt-4">
                    <a href="{{ route('siswa.pendaftaran.create', $eks) }}" 
                        class="block w-full text-center bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Daftar
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Tidak ada ekstrakurikuler tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $ekstrakurikuler->links() }}
        </div>
    </div>
</div>
@endsection




