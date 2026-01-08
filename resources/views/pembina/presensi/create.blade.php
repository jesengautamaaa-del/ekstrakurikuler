@extends('layouts.app')

@section('title', 'Presensi Kegiatan')

@section('content')
<div class="py-6">
    <div class="max-w-6xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('pembina.kegiatan.show', $kegiatan) }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Detail Kegiatan
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Presensi Kegiatan</h1>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $kegiatan->judul }} • {{ $kegiatan->ekstrakurikuler->nama }} • {{ $kegiatan->tanggal->format('d/m/Y') }}
                    </p>
                </div>
                <span class="px-3 py-1 text-xs font-semibold rounded-full
                    @if($kegiatan->tipe == 'latihan') bg-blue-100 text-blue-800
                    @elseif($kegiatan->tipe == 'kompetisi') bg-purple-100 text-purple-800
                    @elseif($kegiatan->tipe == 'event') bg-green-100 text-green-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst($kegiatan->tipe) }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('pembina.presensi.store', $kegiatan) }}">
            @csrf
            <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Daftar Anggota Aktif</h2>
                    <div class="text-sm text-gray-500">
                        Total: <span class="font-semibold">{{ $anggota->count() }}</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($anggota as $i => $a)
                            @php($statusDefault = $presensi_existing[$a->siswa_id] ?? old('status.' . $i, 'hadir'))
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <input type="hidden" name="siswa_id[]" value="{{ $a->siswa_id }}">
                                    {{ $a->siswa->name ?? '-' }}
                                    @if($a->siswa?->email)
                                        <div class="text-xs text-gray-500">{{ $a->siswa->email }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <select name="status[]" class="border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        <option value="hadir" {{ $statusDefault === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                        <option value="izin" {{ $statusDefault === 'izin' ? 'selected' : '' }}>Izin</option>
                                        <option value="sakit" {{ $statusDefault === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                        <option value="alpha" {{ $statusDefault === 'alpha' ? 'selected' : '' }}>Alpha</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4">
                                    <input type="text" name="keterangan[]" placeholder="(Opsional)"
                                           value="{{ old('keterangan.' . $i) }}"
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">
                                    Tidak ada anggota aktif untuk ekstrakurikuler ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-2">
                <a href="{{ route('pembina.kegiatan.show', $kegiatan) }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Batal
                </a>
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Simpan Presensi
                </button>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection

