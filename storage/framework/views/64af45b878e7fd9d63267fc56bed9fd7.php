
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#selesai-<?php echo e($booking->id); ?>">
    Sewa selesai
</button>
<button type="button" class="btn btn-link text-danger ms-auto" data-bs-toggle="modal" data-bs-target="#putus-<?php echo e($booking->id); ?>">
    Putus sewa
</button>

<?php $__env->startPush('modals'); ?>
<div class="modal fade" id="selesai-<?php echo e($booking->id); ?>" tabindex="-1" aria-labelledby="selesai-judul-<?php echo e($booking->id); ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="<?php echo e(route('owner.bookings.finish', $booking)); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5" id="selesai-judul-<?php echo e($booking->id); ?>">Tandai sewa selesai?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p>Sewa <?php echo e($booking->user->name); ?> di slot <?php echo e($booking->slot->code); ?> dinyatakan selesai dan slot kembali kosong.</p>
                <p class="mb-0 text-body-secondary">Penyewa tidak masuk catatan khusus.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">Ya, sewa selesai</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="putus-<?php echo e($booking->id); ?>" tabindex="-1" aria-labelledby="putus-judul-<?php echo e($booking->id); ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="<?php echo e(route('owner.bookings.terminate', $booking)); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5" id="putus-judul-<?php echo e($booking->id); ?>">Putus sewa <?php echo e($booking->user->name); ?>?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    Pakai ini hanya kalau penyewa melanggar atau menunggak. Nama, nomor HP, dan plat
                    penyewa akan masuk catatan khusus dan tidak bisa dibatalkan.
                </div>
                <div class="mb-3">
                    <label class="form-label" for="putus-alasan-<?php echo e($booking->id); ?>">Alasan memutus sewa</label>
                    <input class="form-control" id="putus-alasan-<?php echo e($booking->id); ?>" name="reason" maxlength="200" required>
                </div>
                <div>
                    <label class="form-label" for="putus-tunggakan-<?php echo e($booking->id); ?>">Jumlah tunggakan (Rp)</label>
                    <input class="form-control" id="putus-tunggakan-<?php echo e($booking->id); ?>" type="number" min="0" name="arrears_amount" value="0" required>
                    <div class="form-text">Isi 0 kalau tidak ada tunggakan.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger">Ya, putus sewa</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\laragon\www\Tugas-UX\resources\views/owner/bookings/_actions.blade.php ENDPATH**/ ?>