<button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#tolak-<?php echo e($booking->id); ?>">Tolak</button>

<?php $__env->startPush('modals'); ?>
<div class="modal fade" id="tolak-<?php echo e($booking->id); ?>" tabindex="-1" aria-labelledby="tolak-judul-<?php echo e($booking->id); ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="<?php echo e(route('owner.bookings.reject', $booking)); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5" id="tolak-judul-<?php echo e($booking->id); ?>">Tolak pengajuan <?php echo e($booking->user->name); ?>?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="tolak-alasan-<?php echo e($booking->id); ?>">Alasan penolakan (akan dibaca penyewa)</label>
                <select class="form-select" id="tolak-alasan-<?php echo e($booking->id); ?>" name="reason" required>
                    <option value="">Pilih alasan</option>
                    <option>Mohon maaf, ukuran mobil tidak sesuai dengan kapasitas slot.</option>
                    <option>Mohon maaf, slot sedang tidak tersedia di tanggal tersebut.</option>
                    <option>Mohon maaf, saat ini kami belum bisa menerima pengajuan ini.</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger">Ya, tolak</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\laragon\www\Tugas-UX\resources\views/owner/bookings/_reject.blade.php ENDPATH**/ ?>