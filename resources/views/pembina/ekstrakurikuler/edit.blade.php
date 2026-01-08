@extends('layouts.app')

@section('title', 'Edit Ekstrakurikuler')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('pembina.ekstrakurikuler.show', $ekstrakurikuler) }}" class="text-blue-600 hover:text-blue-900 text-sm">
                ← Kembali ke Detail
            </a>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Ekstrakurikuler: {{ $ekstrakurikuler->nama }}</h1>
        
        <form action="{{ route('pembina.ekstrakurikuler.update', $ekstrakurikuler) }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama *</label>
                    <input type="text" name="nama" id="nama" required value="{{ old('nama', $ekstrakurikuler->nama) }}"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('deskripsi', $ekstrakurikuler->deskripsi) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="hari" class="block text-sm font-medium text-gray-700 mb-2">Hari</label>
                        <select name="hari" id="hari"
                            class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            <option value="">Pilih Hari</option>
                            <option value="Senin" {{ old('hari', $ekstrakurikuler->hari) == 'Senin' ? 'selected' : '' }}>Senin</option>
                            <option value="Selasa" {{ old('hari', $ekstrakurikuler->hari) == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                            <option value="Rabu" {{ old('hari', $ekstrakurikuler->hari) == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                            <option value="Kamis" {{ old('hari', $ekstrakurikuler->hari) == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                            <option value="Jumat" {{ old('hari', $ekstrakurikuler->hari) == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                            <option value="Sabtu" {{ old('hari', $ekstrakurikuler->hari) == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                            <option value="Minggu" {{ old('hari', $ekstrakurikuler->hari) == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                        </select>
                    </div>

                    <div>
                        <label for="tempat" class="block text-sm font-medium text-gray-700 mb-2">Tempat</label>
                        <input type="text" name="tempat" id="tempat" value="{{ old('tempat', $ekstrakurikuler->tempat) }}"
                            class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>

                    <div>
                        <label for="jam_mulai" class="block text-sm font-medium text-gray-700 mb-2">Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="jam_mulai" 
                            value="{{ old('jam_mulai', $ekstrakurikuler->jam_mulai ? \Carbon\Carbon::parse($ekstrakurikuler->jam_mulai)->format('H:i') : '') }}"
                            class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>

                    <div>
                        <label for="jam_selesai" class="block text-sm font-medium text-gray-700 mb-2">Jam Selesai</label>
                        <input type="time" name="jam_selesai" id="jam_selesai" 
                            value="{{ old('jam_selesai', $ekstrakurikuler->jam_selesai ? \Carbon\Carbon::parse($ekstrakurikuler->jam_selesai)->format('H:i') : '') }}"
                            class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>

                    <div>
                        <label for="kuota_maksimal" class="block text-sm font-medium text-gray-700 mb-2">Kuota Maksimal (0 = tidak terbatas)</label>
                        <input type="number" name="kuota_maksimal" id="kuota_maksimal" min="0" 
                            value="{{ old('kuota_maksimal', $ekstrakurikuler->kuota_maksimal) }}"
                            class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>
                </div>

                <div class="flex items-center space-x-6">
                    <label class="inline-flex items-center">
                        <input type="hidden" name="status_pendaftaran" value="0">
                        <input type="checkbox" name="status_pendaftaran" value="1" 
                            {{ old('status_pendaftaran', $ekstrakurikuler->status_pendaftaran) ? 'checked' : '' }}
                            class="form-checkbox">
                        <span class="ml-2">Buka Pendaftaran</span>
                    </label>

                    <label class="inline-flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" 
                            {{ old('is_active', $ekstrakurikuler->is_active) ? 'checked' : '' }}
                            class="form-checkbox">
                        <span class="ml-2">Aktif</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('pembina.ekstrakurikuler.show', $ekstrakurikuler) }}" 
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                    Batal
                </a>
                <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

