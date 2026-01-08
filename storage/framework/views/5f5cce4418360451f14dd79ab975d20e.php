

<?php $__env->startSection('title', 'Daftar Kegiatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Daftar Kegiatan</h1>
        </div>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <form method="GET" action="<?php echo e(route('admin.kegiatan.index')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="ekstrakurikuler_id" class="block text-sm font-medium text-gray-700 mb-2">Ekstrakurikuler</label>
                    <select name="ekstrakurikuler_id" id="ekstrakurikuler_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Ekstrakurikuler</option>
                        <?php $__currentLoopData = $ekstrakurikuler_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($id); ?>" <?php echo e(request('ekstrakurikuler_id') == $id ? 'selected' : ''); ?>>
                                <?php echo e($nama); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label for="tanggal_dari" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Dari</label>
                    <input type="date" name="tanggal_dari" id="tanggal_dari" 
                           value="<?php echo e(request('tanggal_dari')); ?>"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="tanggal_sampai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Sampai</label>
                    <input type="date" name="tanggal_sampai" id="tanggal_sampai" 
                           value="<?php echo e(request('tanggal_sampai')); ?>"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Filter
                    </button>
                    <?php if(request()->anyFilled(['ekstrakurikuler_id', 'tanggal_dari', 'tanggal_sampai'])): ?>
                        <a href="<?php echo e(route('admin.kegiatan.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $kegiatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900"><?php echo e($item->nama); ?></h3>
                        <p class="text-sm text-gray-600 mt-1"><?php echo e($item->ekstrakurikuler->nama); ?> - <?php echo e($item->ekstrakurikuler->pembina->name); ?></p>
                        <p class="text-sm text-gray-500 mt-1"><?php echo e($item->tanggal->format('d M Y')); ?> - <?php echo e($item->waktu); ?></p>
                        <?php if($item->deskripsi): ?>
                            <p class="text-sm text-gray-700 mt-2"><?php echo e(Str::limit($item->deskripsi, 150)); ?></p>
                        <?php endif; ?>
                    </div>
                    <a href="<?php echo e(route('admin.kegiatan.show', $item)); ?>" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                        Detail
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="bg-white shadow rounded-lg p-8 text-center">
                <p class="text-sm text-gray-500">Tidak ada kegiatan</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <?php echo e($kegiatan->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\My Drive\ekstrakurikuler\resources\views/admin/kegiatan/index.blade.php ENDPATH**/ ?>