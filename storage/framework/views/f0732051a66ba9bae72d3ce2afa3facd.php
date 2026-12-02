<?php $__env->startSection('title', 'Pengajuan Saya'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="h3 mb-3">Pengajuan saya</h1>

<?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <h2 class="h5 mb-1"><?php echo e($booking->slot->garage->name); ?> &middot; Slot <?php echo e($booking->slot->code); ?></h2>
                    <div class="text-body-secondary">
                        <?php echo e($booking->start_date->translatedFormat('d M Y')); ?> - <?php echo e($booking->end_date->translatedFormat('d M Y')); ?>

                        &middot; <?php echo e($booking->plate); ?> (<?php echo e($booking->car_type); ?>)
                    </div>
                    <div>Total: Rp <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?></div>
                </div>
                <div><?php echo $__env->make('partials.status-badge', ['booking' => $booking], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            </div>

            <?php if($booking->expires_at && in_array($booking->status, ['menunggu_konfirmasi', 'menunggu_bayar'])): ?>
                <?php
                    $labelBatas = $booking->status === 'menunggu_konfirmasi'
                        ? 'Sisa waktu respon pemilik'
                        : 'Sisa waktu pembayaran';
                ?>
                <p class="small text-warning-emphasis mt-2 mb-0">
                    <?php echo e($labelBatas); ?>:
                    <strong class="js-countdown font-monospace"
                            data-deadline="<?php echo e($booking->expires_at->toIso8601String()); ?>"
                            data-expired-text="Waktu habis">
                        <?php echo e($booking->expires_at->diffForHumans()); ?>

                    </strong>
                    (<?php echo e($booking->expires_at->translatedFormat('d M Y H:i')); ?>). Lewat dari itu pengajuan batal otomatis.
                </p>
            <?php endif; ?>

            <?php if($booking->status === 'ditolak'): ?>
                <p class="mt-2 mb-0">Alasan penolakan: <?php echo e($booking->reject_reason); ?></p>
            <?php endif; ?>

            <?php if($booking->status === 'menunggu_konfirmasi'): ?>
                <form class="mt-3" method="POST" action="<?php echo e(route('bookings.cancel', $booking)); ?>"
                      onsubmit="return confirm('Batalkan pengajuan ini?')">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-outline-danger">Batalkan pengajuan</button>
                </form>
            <?php endif; ?>

            <?php if($booking->status === 'menunggu_bayar'): ?>
                <p class="mt-3 mb-2">Pemilik sudah menerima. Transfer lalu unggah bukti bayar (JPG, PNG, atau PDF, maks. 2 MB).</p>
                <form class="d-flex flex-wrap gap-2" method="POST" action="<?php echo e(route('bookings.proof', $booking)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input class="form-control w-auto" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required>
                    <button class="btn btn-primary">Unggah bukti</button>
                </form>
                <?php if($booking->payment_proof_path): ?>
                    <p class="small mt-2 mb-0">Bukti sudah terkirim, menunggu verifikasi.
                        <a href="<?php echo e(route('files.proof', $booking)); ?>" target="_blank">Lihat bukti</a></p>
                <?php endif; ?>
            <?php endif; ?>

            <?php if(in_array($booking->status, ['menunggu_bayar', 'dibayar'])): ?>
                <hr>
                <h3 class="h6">Surat perjanjian</h3>
                <p class="small text-body-secondary mb-2">Tidak bisa datang langsung atau sedang di luar kota? Cetak surat, tanda tangani bermaterai, lalu unggah foto atau scan-nya di sini. Kirim asli lewat kurir ke pemilik.</p>
                <a class="btn btn-outline-primary btn-sm mb-3" href="<?php echo e(route('agreement.show', $booking)); ?>" target="_blank">Buka surat perjanjian (sudah terisi)</a>
                <a class="btn btn-link btn-sm mb-3" href="<?php echo e(route('agreement.template')); ?>" target="_blank">Templat kosong</a>
                <form class="d-flex flex-wrap gap-2" method="POST" action="<?php echo e(route('bookings.document', $booking)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <select class="form-select w-auto" name="category" aria-label="Jenis surat">
                        <option value="perjanjian">Perjanjian yang sudah ditandatangani</option>
                        <option value="identitas">Foto KTP / STNK</option>
                    </select>
                    <input class="form-control w-auto" type="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required>
                    <button class="btn btn-primary">Unggah surat</button>
                </form>
                <?php $__currentLoopData = $booking->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="small mt-2">
                        <?php echo e(\App\Models\Document::CATEGORIES[$doc->category] ?? $doc->category); ?>:
                        <a href="<?php echo e(route('files.document', $doc)); ?>"><?php echo e($doc->original_name); ?></a>
                        (<?php echo e($doc->created_at->translatedFormat('d M Y')); ?>)
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="text-body-secondary">Belum ada pengajuan. <a href="<?php echo e(route('garages.index')); ?>">Lihat slot</a></p>
<?php endif; ?>

<?php echo e($bookings->links('pagination::bootstrap-5')); ?>


<script>
document.addEventListener('DOMContentLoaded', function () {
    function renderCountdowns() {
        const now = Date.now();

        document.querySelectorAll('.js-countdown[data-deadline]').forEach(function (el) {
            const target = Date.parse(el.dataset.deadline);
            if (Number.isNaN(target)) return;

            const diffMs = target - now;
            if (diffMs <= 0) {
                el.textContent = el.dataset.expiredText || 'Waktu habis';
                return;
            }

            const totalSeconds = Math.floor(diffMs / 1000);
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            const hms = [hours, minutes, seconds]
                .map(function (unit) { return String(unit).padStart(2, '0'); })
                .join(':');

            el.textContent = days > 0 ? `${days} hari ${hms}` : hms;
        });
    }

    renderCountdowns();
    setInterval(renderCountdowns, 1000);
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Tugas-UX\resources\views/bookings/index.blade.php ENDPATH**/ ?>