@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="py-6">
    <div class="max-w-5xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.siswa.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Siswa
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $siswa->name }}</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">NIS</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $siswa->nomor_induk ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Kelas</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $siswa->kelas ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Jurusan</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $siswa->jurusan ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Rombel</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $siswa->rombel->nama_rombel ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Email</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $siswa->email }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Telepon</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $siswa->no_telepon ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Alamat</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $siswa->alamat ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Ekskul yang Diikuti</h2>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ekskul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Instruktur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($anggotaAktif as $a)
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $a->ekstrakurikuler->nama }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $a->ekstrakurikuler->pembina?->name ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Aktif
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada ekskul yang diikuti.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($nilai->isNotEmpty())
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Nilai Ekstrakurikuler</h2>
            </div>
            @foreach($nilai as $semester => $nilaiSemester)
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-md font-semibold text-gray-800 mb-4">{{ $semester }}</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ekstrakurikuler</th>
                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Nilai</th>
                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Huruf</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($nilaiSemester as $n)
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-900">{{ $n->ekstrakurikuler->nama }}</td>
                            <td class="px-4 py-2 text-sm text-center text-gray-900">{{ $n->nilai }}</td>
                            <td class="px-4 py-2 text-sm text-center font-semibold text-gray-900">{{ $n->nilai_huruf }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $n->catatan ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection

