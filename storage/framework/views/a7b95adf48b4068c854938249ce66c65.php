

<?php $__env->startSection('title', 'Daftar Absensi'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Daftar Absensi</h1>
            <a href="<?php echo e(route('pembina.kegiatan.create')); ?>" 
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Tambah Kegiatan
            </a>
        </div>
        
        <!-- Filter Form -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <form method="GET" action="<?php echo e(route('pembina.kegiatan.index')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
                        <a href="<?php echo e(route('pembina.kegiatan.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <!-- Daftar Absensi -->
        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $kegiatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <a href="<?php echo e(route('pembina.kegiatan.show', $item)); ?>" class="hover:text-blue-600">
                                <?php echo e($item->judul); ?>

                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-3"><?php echo e(Str::limit($item->deskripsi ?? '', 150)); ?></p>
                    </div>
                    <div class="flex items-center space-x-2 ml-4">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            <?php if($item->tipe == 'latihan'): ?> bg-blue-100 text-blue-800
                            <?php elseif($item->tipe == 'kompetisi'): ?> bg-purple-100 text-purple-800
                            <?php elseif($item->tipe == 'event'): ?> bg-green-100 text-green-800
                            <?php else: ?> bg-gray-100 text-gray-800
                            <?php endif; ?>">
                            <?php echo e(ucfirst($item->tipe)); ?>

                        </span>
                    </div>
                </div>
                
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Ekstrakurikuler:</dt>
                        <dd class="text-sm text-gray-900 font-medium"><?php echo e($item->ekstrakurikuler->nama); ?></dd>
                    </div>
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Tanggal:</dt>
                        <dd class="text-sm text-gray-900"><?php echo e($item->tanggal->format('d/m/Y')); ?></dd>
                    </div>
                    <?php if($item->jam_mulai && $item->jam_selesai): ?>
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Waktu:</dt>
                        <dd class="text-sm text-gray-900">
                            <?php echo e(\Carbon\Carbon::parse($item->jam_mulai)->format('H:i')); ?> - 
                            <?php echo e(\Carbon\Carbon::parse($item->jam_selesai)->format('H:i')); ?>

                        </dd>
                    </div>
                    <?php endif; ?>
                    <?php if($item->tempat): ?>
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Tempat:</dt>
                        <dd class="text-sm text-gray-900"><?php echo e($item->tempat); ?></dd>
                    </div>
                    <?php endif; ?>
                    <div class="flex items-center">
                        <dt class="text-sm text-gray-500 w-24">Wajib Hadir:</dt>
                        <dd class="text-sm text-gray-900">
                            <?php if($item->wajib_hadir): ?>
                                <span class="text-red-600 font-semibold">Ya</span>
                            <?php else: ?>
                                <span class="text-gray-600">Tidak</span>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
                
                <div class="mt-4 flex items-center space-x-2">
                    <a href="<?php echo e(route('pembina.kegiatan.show', $item)); ?>" 
                       class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Detail
                    </a>
                    <?php if($item->wajib_hadir): ?>
                    <a href="<?php echo e(route('pembina.presensi.create', $item)); ?>" 
                       class="inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Presensi
                    </a>
                    <?php endif; ?>
                    <form action="<?php echo e(route('pembina.kegiatan.destroy', $item)); ?>" method="POST" class="inline"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" 
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="bg-white shadow rounded-lg p-12 text-center">
                <p class="text-gray-500 text-lg">Tidak ada kegiatan ditemukan</p>
                <?php if(request()->anyFilled(['ekstrakurikuler_id', 'tanggal_dari', 'tanggal_sampai'])): ?>
                    <a href="<?php echo e(route('pembina.kegiatan.index')); ?>" class="mt-4 inline-block text-blue-600 hover:text-blue-800">
                        Reset filter
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('pembina.kegiatan.create')); ?>" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Tambah Kegiatan Pertama
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if($kegiatan->hasPages()): ?>
        <div class="mt-6">
            <?php echo e($kegiatan->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\My Drive\ekstrakurikuler\resources\views/pembina/kegiatan/index.blade.php ENDPATH**/ ?>