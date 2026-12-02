<?php
    $color = [
        'menunggu_konfirmasi' => 'warning',
        'menunggu_bayar' => 'info',
        'dibayar' => 'success',
        'selesai' => 'secondary',
        'batal' => 'secondary',
        'ditolak' => 'danger',
        'diputus' => 'danger',
    ][$booking->status] ?? 'secondary';
    $late = $booking->isOverdue();
    $note = $booking->dueNote();
?>
<?php if($late): ?>
    <span class="badge text-bg-danger"><?php echo e($note); ?></span>
<?php else: ?>
    <span class="badge text-bg-<?php echo e($color); ?>"><?php echo e($booking->statusLabel()); ?></span>
    <?php if($note): ?><span class="badge text-bg-warning"><?php echo e($note); ?></span><?php endif; ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\Tugas-UX\resources\views/partials/status-badge.blade.php ENDPATH**/ ?>