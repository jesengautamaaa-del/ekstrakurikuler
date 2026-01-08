@extends('layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Detail Pendaftaran</h1>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Siswa</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->siswa->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">NIS</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->siswa->nomor_induk }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Kelas</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->siswa->kelas }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Ekstrakurikuler</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->ekstrakurikuler->nama }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        @if($pendaftaran->status == 'pending')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                        @elseif($pendaftaran->status == 'approved')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Disetujui</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
                        @endif
                    </dd>
                </div>
                @if($pendaftaran->alasan)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Alasan Pendaftaran</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->alasan }}</dd>
                </div>
                @endif
            </dl>
        </div>

        @if($pendaftaran->status == 'pending')
        <form action="{{ route('pembina.pendaftaran.approve', $pendaftaran) }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Keputusan</label>
                <div class="flex space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="status" value="approved" class="form-radio" required>
                        <span class="ml-2">Setujui</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="status" value="rejected" class="form-radio" required>
                        <span class="ml-2">Tolak</span>
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label for="catatan_pembina" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan (Opsional)
                </label>
                <textarea name="catatan_pembina" id="catatan_pembina" rows="4" 
                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="Berikan catatan untuk siswa...">{{ old('catatan_pembina') }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Simpan Keputusan
                </button>
            </div>
        </form>
        @endif
    </div>
</div>
@endsection




