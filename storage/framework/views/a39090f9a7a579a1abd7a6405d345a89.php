<?php $__env->startSection('title', 'Pengajuan'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Pengajuan &amp; sewa</h1>
    <form method="GET" class="d-flex gap-2">
        <select class="form-select" name="status" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <?php $__currentLoopData = \App\Models\Booking::STATUS_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php if($status === $key): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>
</div>

<?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php
        $flagged = in_array($booking->plate, $flags['plates']) || in_array($booking->user->phone, $flags['phones']);
    ?>
    <div class="card mb-3 <?php echo e($flagged ? 'border-danger' : ''); ?>">
        <div class="card-body">
            <?php if($flagged): ?>
                <div class="alert alert-danger py-2">
                    Perhatian: plat atau nomor HP ini ada di catatan khusus (pernah diputus sepihak atau menunggak).
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                <h2 class="h5 mb-0"><?php echo e($booking->user->name); ?> &middot; Slot <?php echo e($booking->slot->code); ?></h2>
                <div><?php echo $__env->make('partials.status-badge', ['booking' => $booking], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            </div>

            <dl class="row mb-0">
                <dt class="col-sm-4">Garasi</dt>
                <dd class="col-sm-8"><?php echo e($booking->slot->garage->name); ?></dd>
                <dt class="col-sm-4">Nomor HP penyewa</dt>
                <dd class="col-sm-8"><a href="tel:<?php echo e($booking->user->phone); ?>"><?php echo e($booking->user->phone); ?></a></dd>
                <dt class="col-sm-4">Kendaraan</dt>
                <dd class="col-sm-8"><?php echo e($booking->plate); ?> (<?php echo e($booking->car_type); ?>)</dd>
                <dt class="col-sm-4">Masa sewa</dt>
                <dd class="col-sm-8"><?php echo e($booking->start_date->translatedFormat('d M Y')); ?> sampai <?php echo e($booking->end_date->translatedFormat('d M Y')); ?></dd>
                <dt class="col-sm-4">Jatuh tempo</dt>
                <dd class="col-sm-8"><?php echo e($booking->end_date->translatedFormat('d F Y')); ?></dd>
                <dt class="col-sm-4">Total sewa</dt>
                <dd class="col-sm-8">Rp <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?></dd>
                <dt class="col-sm-4">Status bayar</dt>
                <dd class="col-sm-8 mb-0"><?php echo e($booking->paymentLabel()); ?></dd>
            </dl>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <?php if($booking->status === 'menunggu_konfirmasi'): ?>
                    <form method="POST" action="<?php echo e(route('owner.bookings.accept', $booking)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-success">Terima</button>
                    </form>
                    <?php echo $__env->make('owner.bookings._reject', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>

                <?php if($booking->status === 'menunggu_bayar'): ?>
                    <?php if($booking->payment_proof_path): ?>
                        <a class="btn btn-outline-primary" target="_blank" href="<?php echo e(route('files.proof', $booking)); ?>">Lihat bukti bayar</a>
                    <?php else: ?>
                        <span class="align-self-center text-body-secondary">Belum ada bukti bayar.</span>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('owner.bookings.pay', $booking)); ?>"
                          onsubmit="return confirm('Tandai sudah dibayar?')">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-success">Tandai sudah dibayar</button>
                    </form>
                <?php endif; ?>

                <?php if($booking->status === 'dibayar'): ?>
                    <?php echo $__env->make('owner.bookings._actions', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="text-body-secondary">Belum ada pengajuan.</p>
<?php endif; ?>

<?php echo e($bookings->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Tugas-UX\resources\views/owner/bookings/index.blade.php ENDPATH**/ ?>