@extends('layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('pembina.kegiatan.index') }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Absensi
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Tambah Kegiatan</h1>

            <form method="POST" action="{{ route('pembina.kegiatan.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="ekstrakurikuler_id" class="block text-sm font-medium text-gray-700 mb-2">Ekstrakurikuler</label>
                    <select name="ekstrakurikuler_id" id="ekstrakurikuler_id" required
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Ekstrakurikuler</option>
                        @foreach($ekstrakurikuler_list as $id => $nama)
                            <option value="{{ $id }}" {{ old('ekstrakurikuler_id') == $id ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                    <input type="text" name="judul" id="judul" required
                           value="{{ old('judul') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Contoh: Latihan Rutin Mingguan">
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              placeholder="(Opsional)">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" required
                               value="{{ old('tanggal') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="tipe" class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                        <select name="tipe" id="tipe" required
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @php($tipeOld = old('tipe', 'latihan'))
                            <option value="latihan" {{ $tipeOld === 'latihan' ? 'selected' : '' }}>Latihan</option>
                            <option value="kompetisi" {{ $tipeOld === 'kompetisi' ? 'selected' : '' }}>Kompetisi</option>
                            <option value="pertemuan" {{ $tipeOld === 'pertemuan' ? 'selected' : '' }}>Pertemuan</option>
                            <option value="event" {{ $tipeOld === 'event' ? 'selected' : '' }}>Event</option>
                            <option value="lainnya" {{ $tipeOld === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="jam_mulai" class="block text-sm font-medium text-gray-700 mb-2">Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="jam_mulai"
                               value="{{ old('jam_mulai') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="jam_selesai" class="block text-sm font-medium text-gray-700 mb-2">Jam Selesai</label>
                        <input type="time" name="jam_selesai" id="jam_selesai"
                               value="{{ old('jam_selesai') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label for="tempat" class="block text-sm font-medium text-gray-700 mb-2">Tempat</label>
                    <input type="text" name="tempat" id="tempat"
                           value="{{ old('tempat') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Contoh: Lapangan Sekolah">
                </div>

                <div class="flex items-center space-x-3">
                    <input type="hidden" name="wajib_hadir" value="0">
                    <input type="checkbox" name="wajib_hadir" id="wajib_hadir" value="1"
                           {{ old('wajib_hadir', 1) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="wajib_hadir" class="text-sm text-gray-700">
                        Wajib hadir (akan dibuatkan presensi)
                    </label>
                </div>

                <div class="pt-4 flex items-center justify-end space-x-2">
                    <a href="{{ route('pembina.kegiatan.index') }}"
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Batal
                    </a>
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

