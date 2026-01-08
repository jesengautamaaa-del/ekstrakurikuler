

<?php $__env->startSection('title', 'Nilai Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Nilai Saya</h1>
            <a href="<?php echo e(route('siswa.nilai.cetak')); ?>" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Cetak Nilai
            </a>
        </div>

        <?php $__empty_1 = true; $__currentLoopData = $nilai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $semester => $nilaiSemester): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4"><?php echo e($semester); ?></h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ekstrakurikuler</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pembina</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Nilai</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Huruf</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__currentLoopData = $nilaiSemester; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($n->ekstrakurikuler->nama); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo e($n->ekstrakurikuler->pembina->name); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-900"><?php echo e($n->nilai); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-semibold text-gray-900"><?php echo e($n->nilai_huruf); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-700"><?php echo e($n->catatan ?? '-'); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="bg-white shadow rounded-lg p-6">
            <p class="text-sm text-gray-700">
                Belum ada nilai yang tersedia. Fitur input nilai oleh instruktur akan menampilkan nilai Anda di sini.
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\My Drive\ekstrakurikuler\resources\views/siswa/nilai/index.blade.php ENDPATH**/ ?>