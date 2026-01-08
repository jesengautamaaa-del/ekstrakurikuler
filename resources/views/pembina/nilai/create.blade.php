@extends('layouts.app')

@section('title', 'Input Nilai')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('pembina.nilai.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Nilai
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Input Nilai Baru</h1>

            <form method="POST" action="{{ route('pembina.nilai.store') }}">
                @csrf

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="ekstrakurikuler_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Ekstrakurikuler <span class="text-red-500">*</span>
                        </label>
                        <select name="ekstrakurikuler_id" id="ekstrakurikuler_id" required
                                onchange="window.location.href='{{ route('pembina.nilai.create') }}?ekstrakurikuler_id='+this.value"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('ekstrakurikuler_id') border-red-500 @enderror">
                            <option value="">Pilih Ekstrakurikuler</option>
                            @foreach($ekstrakurikuler_list as $id => $nama)
                                <option value="{{ $id }}" {{ old('ekstrakurikuler_id', $ekstrakurikuler_id) == $id ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('ekstrakurikuler_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @if(!$ekstrakurikuler_id)
                            <p class="mt-1 text-sm text-yellow-600">Pilih ekskul terlebih dahulu untuk melihat daftar siswa.</p>
                        @endif
                    </div>

                    <div>
                        <label for="anggota_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Siswa <span class="text-red-500">*</span>
                        </label>
                        <select name="anggota_id" id="anggota_id" required
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('anggota_id') border-red-500 @enderror">
                            <option value="">Pilih Siswa</option>
                            @foreach($anggota_list as $anggota)
                                <option value="{{ $anggota->id }}" data-siswa-id="{{ $anggota->siswa_id }}" {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->siswa->name }} ({{ $anggota->siswa->nomor_induk }})
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nilai" class="block text-sm font-medium text-gray-700 mb-2">
                            Nilai (0-100) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="nilai" id="nilai" min="0" max="100" step="0.01" required
                               value="{{ old('nilai') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nilai') border-red-500 @enderror">
                        @error('nilai')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">
                            Semester <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="semester" id="semester" required
                               value="{{ old('semester') }}"
                               placeholder="Contoh: Ganjil 2024/2025"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('semester') border-red-500 @enderror">
                        @error('semester')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">
                            Catatan (Opsional)
                        </label>
                        <textarea name="catatan" id="catatan" rows="3"
                                  class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('catatan') border-red-500 @enderror">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('pembina.nilai.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan Nilai
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

