

<?php $__env->startSection('title', 'Dashboard Instruktur'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Dashboard Instruktur</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Ekstrakurikuler</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo e($stats['total_ekstrakurikuler']); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Pendaftaran Pending</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo e($stats['total_pendaftaran_pending']); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Anggota</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo e($stats['total_anggota']); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Kegiatan Bulan Ini</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo e($stats['total_kegiatan_bulan_ini']); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Pendaftaran Pending</h3>
                    <div class="overflow-hidden">
                        <?php $__empty_1 = true; $__currentLoopData = $pendaftaran_pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pendaftaran): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border-b border-gray-200 py-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm font-medium text-gray-900"><?php echo e($pendaftaran->siswa->name); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo e($pendaftaran->ekstrakurikuler->nama); ?></p>
                                </div>
                                <a href="<?php echo e(route('pembina.pendaftaran.show', $pendaftaran)); ?>" class="text-blue-600 hover:text-blue-800 text-sm">Detail</a>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-gray-500">Tidak ada pendaftaran pending</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Kegiatan Terdekat</h3>
                    <div class="overflow-hidden">
                        <?php $__empty_1 = true; $__currentLoopData = $kegiatan_terdekat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kegiatan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border-b border-gray-200 py-3">
                            <p class="text-sm font-medium text-gray-900"><?php echo e($kegiatan->judul); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($kegiatan->ekstrakurikuler->nama); ?> - <?php echo e($kegiatan->tanggal->format('d M Y')); ?></p>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-gray-500">Tidak ada kegiatan terdekat</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\My Drive\ekstrakurikuler\resources\views/dashboard/pembina.blade.php ENDPATH**/ ?>