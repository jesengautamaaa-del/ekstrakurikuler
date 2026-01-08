@extends('layouts.app')

@section('title', 'Daftar Kegiatan')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Daftar Kegiatan</h1>
        </div>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="ekstrakurikuler_id" class="block text-sm font-medium text-gray-700 mb-2">Ekstrakurikuler</label>
                    <select name="ekstrakurikuler_id" id="ekstrakurikuler_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Ekstrakurikuler</option>
                        @foreach($ekstrakurikuler_list as $id => $nama)
                            <option value="{{ $id }}" {{ request('ekstrakurikuler_id') == $id ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tanggal_dari" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Dari</label>
                    <input type="date" name="tanggal_dari" id="tanggal_dari" 
                           value="{{ request('tanggal_dari') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="tanggal_sampai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Sampai</label>
                    <input type="date" name="tanggal_sampai" id="tanggal_sampai" 
                           value="{{ request('tanggal_sampai') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Filter
                    </button>
                    @if(request()->anyFilled(['ekstrakurikuler_id', 'tanggal_dari', 'tanggal_sampai']))
                        <a href="{{ route('admin.kegiatan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
        
        <div class="space-y-4">
            @forelse($kegiatan as $item)
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $item->nama }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $item->ekstrakurikuler->nama }} - {{ $item->ekstrakurikuler->pembina->name }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $item->tanggal->format('d M Y') }} - {{ $item->waktu }}</p>
                        @if($item->deskripsi)
                            <p class="text-sm text-gray-700 mt-2">{{ Str::limit($item->deskripsi, 150) }}</p>
                        @endif
                    </div>
                    <a href="{{ route('admin.kegiatan.show', $item) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                        Detail
                    </a>
                </div>
            </div>
            @empty
            <div class="bg-white shadow rounded-lg p-8 text-center">
                <p class="text-sm text-gray-500">Tidak ada kegiatan</p>
            </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $kegiatan->links() }}
        </div>
    </div>
</div>
@endsection

