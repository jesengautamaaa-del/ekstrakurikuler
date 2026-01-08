<?php $__env->startSection('title', 'Cetak Nilai Per Ekskul'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6 print:py-0">
    <div class="max-w-5xl mx-auto print:max-w-full print:mx-0">
        <div class="mb-6 flex justify-between items-center no-print">
            <a href="<?php echo e(route('pembina.nilai.index')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Nilai
            </a>
            <div class="flex space-x-3">
                <a href="<?php echo e(route('pembina.nilai.export-excel', ['ekstrakurikuler_id' => $ekstrakurikuler->id, 'semester' => $semester])); ?>" 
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
                <h2 class="text-2xl font-semibold text-gray-700 mb-1"><?php echo e($ekstrakurikuler->nama); ?></h2>
                <p class="text-lg text-gray-600">Semester: <?php echo e($semester); ?></p>
                <p class="text-sm text-gray-500 mt-2">Pembina: <?php echo e($ekstrakurikuler->pembina->name); ?></p>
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
                    <?php $__empty_1 = true; $__currentLoopData = $nilai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900 border border-gray-300"><?php echo e($index + 1); ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700 border border-gray-300"><?php echo e($n->siswa->nomor_induk); ?></td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900 border border-gray-300"><?php echo e($n->siswa->name); ?></td>
                        <td class="px-4 py-3 text-sm text-center text-gray-900 border border-gray-300"><?php echo e($n->nilai); ?></td>
                        <td class="px-4 py-3 text-sm text-center font-semibold text-gray-900 border border-gray-300"><?php echo e($n->nilai_huruf); ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700 border border-gray-300"><?php echo e($n->catatan ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500 border border-gray-300">Tidak ada data nilai.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="mt-8 flex justify-end">
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-12">Mengetahui,</p>
                    <p class="text-sm font-semibold text-gray-900"><?php echo e($ekstrakurikuler->pembina->name); ?></p>
                    <p class="text-xs text-gray-600">Pembina <?php echo e($ekstrakurikuler->nama); ?></p>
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
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\My Drive\ekstrakurikuler\resources\views/pembina/nilai/cetak.blade.php ENDPATH**/ ?>