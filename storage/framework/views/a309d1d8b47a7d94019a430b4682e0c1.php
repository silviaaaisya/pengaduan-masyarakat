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
            <?php echo e(__('Verifikasi & Tanggapi Pengaduan')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    <?php if(session('success')): ?>
                        <div
                            class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm">
                            <p class="font-bold">Berhasil!</p>
                            <p class="text-sm"><?php echo e(session('success')); ?></p>
                        </div>
                    <?php endif; ?>
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-gray-400 text-sm uppercase tracking-widest">
                                <th class="px-4 py-2">Pelapor</th>
                                <th class="px-4 py-2">Tgl Kejadian</th>
                                <th class="px-4 py-2">Isi Laporan</th>
                                <th class="px-4 py-2 text-center">Status</th>
                                <th class="px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $pengaduans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="bg-gray-50 hover:bg-gray-100 transition duration-200">
                                    <td class="px-4 py-4 rounded-l-xl font-bold text-gray-700">
                                        <?php echo e($item->user->name); ?>

                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-600">
                                        <?php echo e($item->tgl_pengaduan); ?>

                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-600 truncate max-w-xs">
                                        <?php echo e($item->isi_laporan); ?>

                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <?php if($item->status == '0'): ?>
                                            <span
                                                class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs font-bold uppercase">Pending</span>
                                        <?php elseif($item->status == 'proses'): ?>
                                            <span
                                                class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-xs font-bold uppercase">Proses</span>
                                        <?php else: ?>
                                            <span
                                                class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-bold uppercase">Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-4 rounded-r-xl text-center">
                                        <?php if($item->status == '0' || $item->status == 'proses'): ?>
                                            <a href="<?php echo e(route('tanggapan.show', $item->id)); ?>"
                                                class="text-indigo-600 font-bold hover:underline">
                                                Tanggapi
                                            </a>
                                        <?php else: ?>
                                            <span class="text-gray-400 italic">Sudah Ditanggapi</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php endif; ?><?php /**PATH C:\Silvi\pengaduan\resources\views/tanggapan/index.blade.php ENDPATH**/ ?>