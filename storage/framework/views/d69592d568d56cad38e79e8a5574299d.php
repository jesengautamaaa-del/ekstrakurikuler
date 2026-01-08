

<?php $__env->startSection('title', 'Detail Kegiatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="<?php echo e(route('siswa.kegiatan.index')); ?>" 
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Absensi
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex justify-between items-start mb-6">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2"><?php echo e($kegiatan->judul); ?></h1>
                    <p class="text-sm text-gray-500">Ekstrakurikuler: <span class="font-semibold text-gray-700"><?php echo e($kegiatan->ekstrakurikuler->nama); ?></span></p>
                </div>
                <span class="ml-4 px-4 py-2 text-sm font-semibold rounded-full 
                    <?php if($kegiatan->tipe == 'latihan'): ?> bg-blue-100 text-blue-800
                    <?php elseif($kegiatan->tipe == 'kompetisi'): ?> bg-purple-100 text-purple-800
                    <?php elseif($kegiatan->tipe == 'event'): ?> bg-green-100 text-green-800
                    <?php else: ?> bg-gray-100 text-gray-800
                    <?php endif; ?>">
                    <?php echo e(ucfirst($kegiatan->tipe)); ?>

                </span>
            </div>

            <?php if($kegiatan->deskripsi): ?>
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h2>
                <p class="text-gray-700 whitespace-pre-wrap"><?php echo e($kegiatan->deskripsi); ?></p>
            </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kegiatan</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Tanggal</dt>
                            <dd class="text-sm text-gray-900 font-medium"><?php echo e($kegiatan->tanggal->format('d F Y')); ?></dd>
                        </div>
                        <?php if($kegiatan->jam_mulai && $kegiatan->jam_selesai): ?>
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Waktu</dt>
                            <dd class="text-sm text-gray-900 font-medium">
                                <?php echo e(\Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i')); ?> - 
                                <?php echo e(\Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i')); ?>

                            </dd>
                        </div>
                        <?php endif; ?>
                        <?php if($kegiatan->tempat): ?>
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Tempat</dt>
                            <dd class="text-sm text-gray-900 font-medium"><?php echo e($kegiatan->tempat); ?></dd>
                        </div>
                        <?php endif; ?>
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <dt class="text-sm text-gray-500">Wajib Hadir</dt>
                            <dd class="text-sm font-medium">
                                <?php if($kegiatan->wajib_hadir): ?>
                                    <span class="text-red-600">Ya</span>
                                <?php else: ?>
                                    <span class="text-gray-600">Tidak</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Presensi</h2>
                    <?php if($presensi): ?>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600">Status:</span>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                <?php if($presensi->status == 'hadir'): ?> bg-green-100 text-green-800
                                <?php elseif($presensi->status == 'izin'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($presensi->status == 'sakit'): ?> bg-orange-100 text-orange-800
                                <?php else: ?> bg-red-100 text-red-800
                                <?php endif; ?>">
                                <?php echo e(ucfirst($presensi->status)); ?>

                            </span>
                        </div>
                        <?php if($presensi->keterangan): ?>
                        <p class="text-sm text-gray-700 mt-2">
                            <span class="font-medium">Keterangan:</span> <?php echo e($presensi->keterangan); ?>

                        </p>
                        <?php endif; ?>
                        <p class="text-xs text-gray-500 mt-2">
                            Dicatat pada: <?php echo e($presensi->created_at->format('d/m/Y H:i')); ?>

                        </p>
                    </div>
                    <?php else: ?>
                    <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                        <p class="text-sm text-yellow-800">
                            <span class="font-medium">Belum ada presensi</span><br>
                            Presensi akan dicatat oleh pembina setelah kegiatan selesai.
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Dibuat oleh: <?php echo e($kegiatan->creator->name ?? 'Sistem'); ?></span>
                    <span>Dibuat pada: <?php echo e($kegiatan->created_at->format('d/m/Y H:i')); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\My Drive\ekstrakurikuler\resources\views/siswa/kegiatan/show.blade.php ENDPATH**/ ?>