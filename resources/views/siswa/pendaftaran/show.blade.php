@extends('layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('siswa.pendaftaran.status') }}" class="text-blue-600 hover:text-blue-900 text-sm">
                ← Kembali ke Status Pendaftaran
            </a>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Detail Pendaftaran</h1>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Ekstrakurikuler</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->ekstrakurikuler->nama }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Instruktur</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->ekstrakurikuler->pembina->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Pendaftaran</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->tanggal_pendaftaran->format('d M Y H:i') }}</dd>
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
                @if($pendaftaran->catatan_pembina)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Catatan Instruktur</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->catatan_pembina }}</dd>
                </div>
                @endif
                @if($pendaftaran->tanggal_disetujui)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Disetujui</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->tanggal_disetujui->format('d M Y H:i') }}</dd>
                </div>
                @endif
                @if($pendaftaran->disetujuiOleh)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Disetujui Oleh</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $pendaftaran->disetujuiOleh->name }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </div>
</div>
@endsection


