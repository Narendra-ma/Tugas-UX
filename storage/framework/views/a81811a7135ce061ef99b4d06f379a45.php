<?php $__env->startSection('title', 'Garasi & Slot'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Garasi &amp; slot saya</h1>
    <?php if($garages->isEmpty()): ?>
        <a class="btn btn-primary" href="<?php echo e(route('owner.garages.create')); ?>">Tambah garasi</a>
    <?php endif; ?>
</div>

<?php $__empty_1 = true; $__currentLoopData = $garages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $garage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between flex-wrap gap-2">
            <div>
                <h2 class="h5 mb-1"><?php echo e($garage->name); ?> <?php if (! ($garage->is_active)): ?><span class="badge text-bg-secondary">Nonaktif</span><?php endif; ?></h2>
                <div class="text-body-secondary"><?php echo e($garage->city); ?> &middot; <?php echo e($garage->slots->where('is_active', true)->count()); ?> slot aktif</div>
                <div>Rp <?php echo e(number_format($garage->price_monthly, 0, ',', '.')); ?> / bulan</div>
            </div>
            <div><a class="btn btn-outline-primary" href="<?php echo e(route('owner.garages.edit', $garage)); ?>">Ubah</a></div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="text-body-secondary">Belum ada garasi.</p>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Tugas-UX\resources\views/owner/garages/index.blade.php ENDPATH**/ ?>