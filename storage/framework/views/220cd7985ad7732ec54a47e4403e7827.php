<?php $__env->startSection('title', 'Surat'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Surat perjanjian &amp; berkas</h1>
    <a class="btn btn-outline-primary" href="<?php echo e(route('agreement.template')); ?>" target="_blank">Templat surat perjanjian</a>
</div>

<h2 class="h5">Arsip per slot</h2>
<div class="row g-2 mb-2">
    <?php $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-4 col-lg-2">
            <a class="card text-decoration-none h-100 <?php echo e((string) $slotId === (string) $slot->id ? 'border-primary' : ''); ?>"
               href="<?php echo e(route('owner.documents.index', ['slot' => $slot->id])); ?>">
                <div class="card-body text-center py-3">
                    <div class="h5 mb-0"><?php echo e($slot->code); ?></div>
                    <div class="small text-body-secondary"><?php echo e($counts[$slot->id] ?? 0); ?> berkas</div>
                </div>
            </a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php if($slotId): ?><p><a href="<?php echo e(route('owner.documents.index')); ?>">Tampilkan semua slot</a></p><?php endif; ?>

<div class="card card-body mb-4 small">
    <strong>Setelah sewa selesai dan tidak diperpanjang</strong>
    <ul class="mb-0 mt-1">
        <li>Surat perjanjian dan bukti bayar disimpan permanen sebagai bukti kedua pihak. Berkas ini tidak bisa dihapus.</li>
        <li>Foto KTP atau STNK dihapus otomatis <?php echo e(\App\Models\Document::PURGE_DAYS); ?> hari setelah sewa ditandai selesai, karena berisi data pribadi.</li>
        <li>Penyewa yang diputus sepihak: foto identitasnya tidak dihapus otomatis, supaya pemilik masih punya data untuk menagih tunggakan. Hapus sendiri kalau sudah tidak perlu.</li>
    </ul>
</div>

<form class="card card-body mb-4" method="POST" action="<?php echo e(route('owner.documents.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <h2 class="h5">Unggah surat baru</h2>
    <div class="row g-2">
        <div class="col-md-4">
            <label class="form-label" for="booking_id">Penyewa</label>
            <select class="form-select" id="booking_id" name="booking_id" required>
                <option value="">Pilih penyewa</option>
                <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($b->id); ?>"><?php echo e($b->user->name); ?> - <?php echo e($b->plate); ?> - Slot <?php echo e($b->slot->code); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="category">Kategori</label>
            <select class="form-select" id="category" name="category" required>
                <?php $__currentLoopData = \App\Models\Document::CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>"><?php echo e($name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="file">Foto / PDF (maks. 4 MB)</label>
            <input class="form-control" type="file" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">Unggah</button>
        </div>
    </div>
</form>

<form class="row g-2 mb-3" method="GET">
    <?php if($slotId): ?><input type="hidden" name="slot" value="<?php echo e($slotId); ?>"><?php endif; ?>
    <div class="col-md-5">
        <input class="form-control" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama penyewa, plat, atau kode slot">
    </div>
    <div class="col-md-4">
        <select class="form-select" name="category">
            <option value="">Semua kategori</option>
            <?php $__currentLoopData = \App\Models\Document::CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php if($category === $key): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>

<table class="table align-middle">
    <thead><tr><th>Penyewa</th><th>Slot</th><th>Kategori</th><th>Berkas</th><th>Diunggah</th><th>Penyimpanan</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($doc->booking->user->name); ?><br><span class="small text-body-secondary"><?php echo e($doc->booking->plate); ?></span></td>
            <td><?php echo e($doc->booking->slot->code); ?></td>
            <td><?php echo e(\App\Models\Document::CATEGORIES[$doc->category] ?? $doc->category); ?></td>
            <td><a href="<?php echo e(route('files.document', $doc)); ?>"><?php echo e($doc->original_name); ?></a></td>
            <td><?php echo e($doc->created_at->translatedFormat('d M Y')); ?><br><span class="small text-body-secondary">oleh <?php echo e($doc->uploaded_by === 'tenant' ? 'penyewa' : 'pemilik'); ?></span></td>
            <td>
                <?php if($doc->isPermanent()): ?>
                    <span class="badge text-bg-success">Permanen</span>
                <?php else: ?>
                    <?php if($doc->purgeOn()): ?><div class="small mb-1">Dihapus <?php echo e($doc->purgeOn()->translatedFormat('d M Y')); ?></div><?php endif; ?>
                    <form method="POST" action="<?php echo e(route('owner.documents.destroy', $doc)); ?>" onsubmit="return confirm('Hapus berkas ini? Tidak bisa dikembalikan.')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-body-secondary">Belum ada surat.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?php echo e($documents->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Tugas-UX\resources\views/owner/documents/index.blade.php ENDPATH**/ ?>