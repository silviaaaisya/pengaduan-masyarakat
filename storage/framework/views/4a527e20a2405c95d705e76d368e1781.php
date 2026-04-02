<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Dashboard Pengaduan')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-6 bg-white shadow-sm rounded-2xl border border-gray-100">
                <h3 class="text-lg font-bold mb-4">Buat Laporan Baru</h3>
                <?php if($errors->any()): ?>
                    <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-xl">
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-xl">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>
                <form action="<?php echo e(route('pengaduan.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <textarea name="isi_laporan" class="w-full rounded-xl border-gray-200 mb-4"
                        placeholder="Apa yang ingin Anda laporkan?" required></textarea>
                    <input type="file" name="foto" class="mb-4 block w-full text-sm text-gray-500" required>
                    <button type="submit"
                        class="bg-black text-white px-6 py-2 rounded-xl font-bold hover:bg-gray-800 transition">
                        Kirim Pengaduan
                    </button>
                </form>
            </div>

            <div class="p-6 bg-white shadow-sm rounded-2xl border border-gray-100">
                <h3 class="font-semibold text-lg text-gray-800 mb-4">Riwayat Laporan Anda</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 uppercase text-xs font-bold border-b border-gray-50">
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Isi Laporan</th>
                                <th class="px-4 py-3">Foto</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm">
                            <?php $__empty_1 = true; $__currentLoopData = $pengaduans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="px-4 py-4"><?php echo e($p->tg_pengaduan->format('d M Y')); ?></td>
                                    <td class="px-4 py-4"><?php echo e(Str::limit($p->isi_laporan, 50)); ?></td>
                                    <td class="px-4 py-4">
                                        <img src="<?php echo e(asset('assets/pengaduan/' . $p->foto)); ?>" 
     class="w-16 h-16 object-cover rounded-lg shadow-sm"
     onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <?php if($p->status == '0'): ?>
                                            <span
                                                class="px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-bold">Menunggu</span>
                                        <?php elseif($p->status == 'proses'): ?>
                                            <span
                                                class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-bold">Proses</span>
                                        <?php else: ?>
                                            <span
                                                class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-bold">Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-gray-400 italic">Belum ada riwayat laporan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Silvi\pengaduan\resources\views/dashboard.blade.php ENDPATH**/ ?>