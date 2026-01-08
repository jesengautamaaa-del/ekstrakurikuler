@extends('layouts.app')

@section('title', 'Daftar Ekstrakurikuler')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Pendaftaran Ekstrakurikuler: {{ $ekstrakurikuler->nama }}</h1>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Ekstrakurikuler</h3>
            <dl class="grid grid-cols-1 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Instruktur</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->pembina->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Hari</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->hari ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Waktu</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        @if($ekstrakurikuler->jam_mulai && $ekstrakurikuler->jam_selesai)
                            {{ date('H:i', strtotime($ekstrakurikuler->jam_mulai)) }} - {{ date('H:i', strtotime($ekstrakurikuler->jam_selesai)) }}
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tempat</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->tempat ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Kuota</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $ekstrakurikuler->jumlahAnggotaAktif() }} / {{ $ekstrakurikuler->kuota_maksimal == 0 ? 'Tidak terbatas' : $ekstrakurikuler->kuota_maksimal }}
                    </dd>
                </div>
                @if($ekstrakurikuler->deskripsi)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $ekstrakurikuler->deskripsi }}</dd>
                </div>
                @endif
            </dl>
        </div>

        <form action="{{ route('siswa.pendaftaran.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf
            <input type="hidden" name="ekstrakurikuler_id" value="{{ $ekstrakurikuler->id }}">
            
            <div class="mb-4">
                <label for="alasan" class="block text-sm font-medium text-gray-700 mb-2">
                    Alasan Pendaftaran (Opsional)
                </label>
                <textarea name="alasan" id="alasan" rows="4" 
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="Jelaskan alasan Anda ingin bergabung dengan ekstrakurikuler ini...">{{ old('alasan') }}</textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('siswa.pendaftaran.index') }}" 
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                    Batal
                </a>
                <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Daftar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection




