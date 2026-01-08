

<?php $__env->startSection('title', 'Detail Kegiatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-5xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <a href="<?php echo e(route('pembina.kegiatan.index')); ?>"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Kembali ke Daftar Absensi
            </a>
            <div class="flex items-center space-x-2">
                <?php if($kegiatan->wajib_hadir): ?>
                    <a href="<?php echo e(route('pembina.presensi.create', $kegiatan)); ?>"
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Presensi
                    </a>
                <?php endif; ?>
                <form action="<?php echo e(route('pembina.kegiatan.destroy', $kegiatan)); ?>" method="POST"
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

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start mb-6">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2"><?php echo e($kegiatan->judul); ?></h1>
                    <p class="text-sm text-gray-500">
                        Ekstrakurikuler:
                        <span class="font-semibold text-gray-700"><?php echo e($kegiatan->ekstrakurikuler->nama); ?></span>
                    </p>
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Presensi</h2>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-700">
                            Total anggota aktif: <span class="font-semibold"><?php echo e($anggota->count()); ?></span>
                        </p>
                        <p class="text-sm text-gray-700 mt-1">
                            Presensi tercatat: <span class="font-semibold"><?php echo e($kegiatan->presensi->count()); ?></span>
                        </p>
                        <?php if(!$kegiatan->wajib_hadir): ?>
                            <p class="text-xs text-gray-500 mt-3">Kegiatan ini tidak mewajibkan presensi.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Dibuat oleh: <?php echo e($kegiatan->creator->name ?? 'Sistem'); ?></span>
                    <span>Dibuat pada: <?php echo e($kegiatan->created_at->format('d/m/Y H:i')); ?></span>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Daftar Anggota (Aktif)</h2>
            </div>

            <?php ($presensiMap = $kegiatan->presensi->keyBy('siswa_id')); ?>

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Presensi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $anggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($p = $presensiMap->get($a->siswa_id)); ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo e($a->siswa->name ?? '-'); ?>

                                <?php if($a->siswa?->email): ?>
                                    <div class="text-xs text-gray-500"><?php echo e($a->siswa->email); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($p): ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        <?php if($p->status === 'hadir'): ?> bg-green-100 text-green-800
                                        <?php elseif($p->status === 'izin'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($p->status === 'sakit'): ?> bg-orange-100 text-orange-800
                                        <?php else: ?> bg-red-100 text-red-800
                                        <?php endif; ?>">
                                        <?php echo e(ucfirst($p->status)); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Belum diisi
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <?php echo e($p?->keterangan ?: '-'); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">
                                Tidak ada anggota aktif pada ekstrakurikuler ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\My Drive\ekstrakurikuler\resources\views/pembina/kegiatan/show.blade.php ENDPATH**/ ?>