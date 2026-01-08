@extends('layouts.app')

@section('title', 'Daftar Nilai')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Daftar Nilai</h1>
            <a href="{{ route('pembina.nilai.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Input Nilai Baru
            </a>
        </div>

        <!-- Filter Form -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <form method="GET" action="{{ route('pembina.nilai.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                    <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                    <input type="text" name="semester" id="semester" value="{{ request('semester') }}" 
                           placeholder="Contoh: Ganjil 2024/2025" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Filter
                    </button>
                    @if(request()->anyFilled(['ekstrakurikuler_id', 'semester']))
                        <a href="{{ route('pembina.nilai.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ekstrakurikuler</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Semester</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($nilai as $n)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $n->siswa->name }}</div>
                            <div class="text-sm text-gray-500">{{ $n->siswa->nomor_induk }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $n->ekstrakurikuler->nama }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">{{ $n->nilai }}</span>
                            <span class="text-xs text-gray-500 ml-1">({{ $n->nilai_huruf }})</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $n->semester }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('pembina.nilai.edit', $n) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada nilai yang diinput.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $nilai->links() }}
        </div>

        <!-- Cetak Nilai -->
        <div class="mt-6 bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Cetak Nilai Per Ekskul</h2>
            <form method="GET" action="{{ route('pembina.nilai.cetak') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="cetak_ekstrakurikuler_id" class="block text-sm font-medium text-gray-700 mb-2">Ekstrakurikuler</label>
                    <select name="ekstrakurikuler_id" id="cetak_ekstrakurikuler_id" required 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Ekskul</option>
                        @foreach($ekstrakurikuler_list as $id => $nama)
                            <option value="{{ $id }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cetak_semester" class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                    <input type="text" name="semester" id="cetak_semester" required 
                           placeholder="Contoh: Ganjil 2024/2025" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Cetak Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

