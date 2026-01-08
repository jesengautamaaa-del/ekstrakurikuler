@extends('layouts.app')

@section('title', 'Cetak Nilai Per Ekskul')

@section('content')
<div class="py-6 print:py-0">
    <div class="max-w-5xl mx-auto print:max-w-full print:mx-0">
        <div class="mb-6 flex justify-between items-center no-print">
            <a href="{{ route('pembina.nilai.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Nilai
            </a>
            <div class="flex space-x-3">
                <a href="{{ route('pembina.nilai.export-excel', ['ekstrakurikuler_id' => $ekstrakurikuler->id, 'semester' => $semester]) }}" 
                   class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Export ke Excel
                </a>
                <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Print
                </button>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-8 print:shadow-none print:p-4">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">DAFTAR NILAI EKSTRAKURIKULER</h1>
                <h2 class="text-2xl font-semibold text-gray-700 mb-1">{{ $ekstrakurikuler->nama }}</h2>
                <p class="text-lg text-gray-600">Semester: {{ $semester }}</p>
                <p class="text-sm text-gray-500 mt-2">Pembina: {{ $ekstrakurikuler->pembina->name }}</p>
            </div>

            <table class="min-w-full divide-y divide-gray-200 border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase border border-gray-300">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase border border-gray-300">NIS</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase border border-gray-300">Nama Siswa</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase border border-gray-300">Nilai</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase border border-gray-300">Huruf</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase border border-gray-300">Catatan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($nilai as $index => $n)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900 border border-gray-300">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 border border-gray-300">{{ $n->siswa->nomor_induk }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900 border border-gray-300">{{ $n->siswa->name }}</td>
                        <td class="px-4 py-3 text-sm text-center text-gray-900 border border-gray-300">{{ $n->nilai }}</td>
                        <td class="px-4 py-3 text-sm text-center font-semibold text-gray-900 border border-gray-300">{{ $n->nilai_huruf }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 border border-gray-300">{{ $n->catatan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500 border border-gray-300">Tidak ada data nilai.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-8 flex justify-end">
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-12">Mengetahui,</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $ekstrakurikuler->pembina->name }}</p>
                    <p class="text-xs text-gray-600">Pembina {{ $ekstrakurikuler->nama }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    @page {
        margin: 1cm;
    }
    
    /* Sembunyikan semua navbar */
    nav,
    nav *,
    .bg-white.shadow-lg {
        display: none !important;
        visibility: hidden !important;
    }
    
    body {
        background: white !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    
    .print\:shadow-none {
        box-shadow: none;
    }
    
    .no-print,
    .no-print * {
        display: none !important;
        visibility: hidden !important;
    }
    
    .max-w-5xl {
        max-width: 100% !important;
        margin: 0 !important;
    }
    
    .py-6 {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }
    
    .p-8 {
        padding: 1rem !important;
    }
    
    table {
        page-break-inside: auto;
    }
    
    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
}
</style>
@endsection

