@extends('layouts.app')

@section('title', 'Detail Kegiatan')

@section('content')
<div class="py-6">
    <div class="max-w-5xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('pembina.kegiatan.index') }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Absensi
            </a>
            <div class="flex items-center space-x-2">
                @if($kegiatan->wajib_hadir)
                    <a href="{{ route('pembina.presensi.create', $kegiatan) }}"
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Presensi
                    </a>
                @endif
                <form action="{{ route('pembina.kegiatan.destroy', $kegiatan) }}" method="POST"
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

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start mb-6">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $kegiatan->judul }}</h1>
                    <p class="text-sm text-gray-500">
                        Ekstrakurikuler:
                        <span class="font-semibold text-gray-700">{{ $kegiatan->ekstrakurikuler->nama }}</span>
                    </p>
                </div>
                <span class="ml-4 px-4 py-2 text-sm font-semibold rounded-full
                    @if($kegiatan->tipe == 'latihan') bg-blue-100 text-blue-800
                    @elseif($kegiatan->tipe == 'kompetisi') bg-purple-100 text-purple-800
                    @elseif($kegiatan->tipe == 'event') bg-green-100 text-green-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst($kegiatan->tipe) }}
                </span>
            </div>

            @if($kegiatan->deskripsi)
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h2>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $kegiatan->deskripsi }}</p>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kegiatan</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Tanggal</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->tanggal->format('d F Y') }}</dd>
                        </div>
                        @if($kegiatan->jam_mulai && $kegiatan->jam_selesai)
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Waktu</dt>
                            <dd class="text-sm text-gray-900 font-medium">
                                {{ \Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i') }}
                            </dd>
                        </div>
                        @endif
                        @if($kegiatan->tempat)
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Tempat</dt>
                            <dd class="text-sm text-gray-900 font-medium">{{ $kegiatan->tempat }}</dd>
                        </div>
                        @endif
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Wajib Hadir</dt>
                            <dd class="text-sm font-medium">
                                @if($kegiatan->wajib_hadir)
                                    <span class="text-red-600">Ya</span>
                                @else
                                    <span class="text-gray-600">Tidak</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Presensi</h2>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-700">
                            Total anggota aktif: <span class="font-semibold">{{ $anggota->count() }}</span>
                        </p>
                        <p class="text-sm text-gray-700 mt-1">
                            Presensi tercatat: <span class="font-semibold">{{ $kegiatan->presensi->count() }}</span>
                        </p>
                        @if(!$kegiatan->wajib_hadir)
                            <p class="text-xs text-gray-500 mt-3">Kegiatan ini tidak mewajibkan presensi.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Dibuat oleh: {{ $kegiatan->creator->name ?? 'Sistem' }}</span>
                    <span>Dibuat pada: {{ $kegiatan->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Daftar Anggota (Aktif)</h2>
            </div>

            @php($presensiMap = $kegiatan->presensi->keyBy('siswa_id'))

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Presensi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($anggota as $a)
                        @php($p = $presensiMap->get($a->siswa_id))
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $a->siswa->name ?? '-' }}
                                @if($a->siswa?->email)
                                    <div class="text-xs text-gray-500">{{ $a->siswa->email }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($p)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($p->status === 'hadir') bg-green-100 text-green-800
                                        @elseif($p->status === 'izin') bg-yellow-100 text-yellow-800
                                        @elseif($p->status === 'sakit') bg-orange-100 text-orange-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Belum diisi
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $p?->keterangan ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">
                                Tidak ada anggota aktif pada ekstrakurikuler ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

