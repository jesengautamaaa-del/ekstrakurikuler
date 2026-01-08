@extends('layouts.app')

@section('title', 'Daftar Absensi')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Daftar Absensi</h1>
            <a href="{{ route('pembina.kegiatan.create') }}" 
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Tambah Kegiatan
            </a>
        </div>
        
        <!-- Filter Form -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <form method="GET" action="{{ route('pembina.kegiatan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
                        <a href="{{ route('pembina.kegiatan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
        
        <!-- Daftar Absensi -->
        <div class="space-y-4">
            @forelse($kegiatan as $item)
            <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <a href="{{ route('pembina.kegiatan.show', $item) }}" class="hover:text-blue-600">
                                {{ $item->judul }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-3">{{ Str::limit($item->deskripsi ?? '', 150) }}</p>
                    </div>
                    <div class="flex items-center space-x-2 ml-4">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            @if($item->tipe == 'latihan') bg-blue-100 text-blue-800
                            @elseif($item->tipe == 'kompetisi') bg-purple-100 text-purple-800
                            @elseif($item->tipe == 'event') bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($item->tipe) }}
                        </span>
                    </div>
                </div>
                
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Ekstrakurikuler:</dt>
                        <dd class="text-sm text-gray-900 font-medium">{{ $item->ekstrakurikuler->nama }}</dd>
                    </div>
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Tanggal:</dt>
                        <dd class="text-sm text-gray-900">{{ $item->tanggal->format('d/m/Y') }}</dd>
                    </div>
                    @if($item->jam_mulai && $item->jam_selesai)
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Waktu:</dt>
                        <dd class="text-sm text-gray-900">
                            {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                        </dd>
                    </div>
                    @endif
                    @if($item->tempat)
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Tempat:</dt>
                        <dd class="text-sm text-gray-900">{{ $item->tempat }}</dd>
                    </div>
                    @endif
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Wajib Hadir:</dt>
                        <dd class="text-sm text-gray-900">
                            @if($item->wajib_hadir)
                                <span class="text-red-600 font-semibold">Ya</span>
                            @else
                                <span class="text-gray-600">Tidak</span>
                            @endif
                        </dd>
                    </div>
                </dl>
                
                <div class="mt-4 flex items-center space-x-2">
                    <a href="{{ route('pembina.kegiatan.show', $item) }}" 
                       class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Detail
                    </a>
                    @if($item->wajib_hadir)
                    <a href="{{ route('pembina.presensi.create', $item) }}" 
                       class="inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Presensi
                    </a>
                    @endif
                    <form action="{{ route('pembina.kegiatan.destroy', $item) }}" method="POST" class="inline"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white shadow rounded-lg p-12 text-center">
                <p class="text-gray-500 text-lg">Tidak ada kegiatan ditemukan</p>
                @if(request()->anyFilled(['ekstrakurikuler_id', 'tanggal_dari', 'tanggal_sampai']))
                    <a href="{{ route('pembina.kegiatan.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800">
                        Reset filter
                    </a>
                @else
                    <a href="{{ route('pembina.kegiatan.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Tambah Kegiatan Pertama
                    </a>
                @endif
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($kegiatan->hasPages())
        <div class="mt-6">
            {{ $kegiatan->links() }}
        </div>
        @endif
    </div>
</div>
@endsection


