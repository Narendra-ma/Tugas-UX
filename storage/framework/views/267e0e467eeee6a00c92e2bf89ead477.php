<?php $__env->startSection('title', 'Ringkasan'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $lateBySlot = $overdue->keyBy('slot_id');
    $guideSteps = [
        ['Atur garasi dan slot', 'Cek nama garasi, tarif sewa, dan slot mana yang aktif.', 'Buka Slot', route('owner.garages.index')],
        ['Jawab pengajuan sewa', 'Terima atau tolak pengajuan dalam 1x24 jam. Alasan penolakan sudah disiapkan dengan bahasa sopan.', 'Buka Pengajuan', route('owner.bookings.index')],
        ['Catat pembayaran', 'Setelah uang masuk, tekan "Tandai sudah dibayar" supaya slot tercatat terisi.', 'Buka Pengajuan', route('owner.bookings.index')],
        ['Simpan surat perjanjian', 'Foto atau unggah surat yang sudah ditandatangani supaya mudah dicari lagi.', 'Buka Surat', route('owner.documents.index')],
    ];
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">Ringkasan</h1>
        <div class="text-body-secondary"><?php echo e(today()->translatedFormat('l, j F Y')); ?></div>
    </div>
    <button type="button" class="btn btn-outline-primary d-none" id="guide-open">Tampilkan panduan</button>
</div>

<section class="card border-primary border-2 mb-4 d-none" id="guide-card" aria-labelledby="guide-title">
    <div class="card-body p-4">
        <h2 class="h4" id="guide-title">Selamat datang, mulai dari sini</h2>
        <p class="mb-3">Ikuti empat langkah ini satu per satu. Anda bisa menutup panduan ini dan membukanya lagi kapan saja lewat tombol "Tampilkan panduan".</p>
        <ol class="list-unstyled mb-4">
            <?php $__currentLoopData = $guideSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$title, $desc, $label, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="d-flex gap-3 align-items-start mb-3">
                    <span class="badge rounded-pill text-bg-primary fs-5 flex-shrink-0"><?php echo e($i + 1); ?></span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold"><?php echo e($title); ?></div>
                        <div class="text-body-secondary mb-2"><?php echo e($desc); ?></div>
                        <a class="btn btn-outline-primary" href="<?php echo e($url); ?>"><?php echo e($label); ?></a>
                    </div>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>
        <button type="button" class="btn btn-primary" id="guide-close">Mengerti, tutup panduan</button>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a class="card h-100 text-decoration-none" href="<?php echo e(route('owner.bookings.index', ['status' => 'menunggu_konfirmasi'])); ?>">
            <div class="card-body">
                <div class="text-body-secondary">Pengajuan menunggu</div>
                <div class="display-6 fw-semibold"><?php echo e($pendingCount); ?></div>
                <div class="small text-body-secondary">perlu dijawab</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a class="card h-100 text-decoration-none" href="<?php echo e(route('owner.bookings.index', ['status' => 'dibayar'])); ?>">
            <div class="card-body">
                <div class="text-body-secondary">Sewa aktif</div>
                <div class="display-6 fw-semibold"><?php echo e($activeCount); ?></div>
                <div class="small text-body-secondary">sudah dibayar</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-body-secondary">Slot kosong hari ini</div>
                <div class="display-6 fw-semibold"><?php echo e($freeSlots); ?></div>
                <div class="small text-body-secondary">dari <?php echo e($totalSlots); ?> slot aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-body-secondary">Pendapatan bulan ini</div>
                <div class="fs-3 fw-semibold">Rp <?php echo e(number_format($revenue, 0, ',', '.')); ?></div>
                <div class="small text-body-secondary">yang sudah dibayar</div>
            </div>
        </div>
    </div>
</div>

<h2 class="h5">Perlu perhatian</h2>
<div class="card mb-4">
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $overdue->concat($dueSoon); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $late = $booking->isOverdue(); ?>
            <div class="list-group-item p-3 <?php echo e($late ? 'border-start border-danger border-4' : 'border-start border-warning border-4'); ?>">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <div class="fw-semibold"><?php echo e($booking->user->name); ?> &middot; Slot <?php echo e($booking->slot->code); ?> &middot; <?php echo e($booking->plate); ?></div>
                        <div>Jatuh tempo <?php echo e($booking->end_date->translatedFormat('d F Y')); ?></div>
                    </div>
                    <div><?php echo $__env->make('partials.status-badge', ['booking' => $booking], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a class="btn btn-outline-primary" href="tel:<?php echo e($booking->user->phone); ?>">Hubungi <?php echo e($booking->user->phone); ?></a>
                    <?php echo $__env->make('owner.bookings._actions', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="list-group-item p-3 text-body-secondary">Tidak ada sewa yang terlambat atau jatuh tempo dalam 3 hari ke depan.</div>
        <?php endif; ?>
    </div>
</div>

<h2 class="h5">Slot hari ini</h2>
<div class="row g-2 mb-4">
    <?php $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $b = $slot->bookings->first();
            $late = $lateBySlot->get($slot->id);
            $state = $late ? ['Terlambat', 'danger'] : (! $b ? ['Kosong', 'success'] : ($b->status === 'dibayar' ? ['Terisi', 'secondary'] : ['Menunggu', 'warning']));
            $who = $late ?? $b;
        ?>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="border rounded p-2 text-center h-100">
                <div class="h5 mb-1"><?php echo e($slot->code); ?></div>
                <span class="badge text-bg-<?php echo e($state[1]); ?>"><?php echo e($state[0]); ?></span>
                <?php if($who): ?><div class="small mt-1"><?php echo e($who->user->name); ?><br><?php echo e($who->plate); ?></div><?php endif; ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if($blacklist->isNotEmpty()): ?>
    <h2 class="h5">Catatan khusus</h2>
    <p class="text-body-secondary">Penyewa yang pernah diputus sewanya atau menunggak.</p>
    <div class="card mb-4">
        <ul class="list-group list-group-flush">
            <?php $__currentLoopData = $blacklist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="list-group-item">
                    <div class="fw-semibold"><?php echo e($row->name); ?> &middot; <?php echo e($row->plate); ?></div>
                    <div><?php echo e($row->reason); ?><?php if($row->arrears_amount > 0): ?> &middot; menunggak Rp <?php echo e(number_format($row->arrears_amount, 0, ',', '.')); ?><?php endif; ?></div>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<script>
(function () {
    const key = 'garasi_surya_panduan_pemilik_<?php echo e(auth()->id()); ?>';
    const card = document.getElementById('guide-card');
    const openBtn = document.getElementById('guide-open');
    const show = (on) => {
        card.classList.toggle('d-none', !on);
        openBtn.classList.toggle('d-none', on);
    };
    let seen = false;
    try { seen = localStorage.getItem(key) === '1'; } catch (e) {}
    show(!seen);

    document.getElementById('guide-close').addEventListener('click', () => {
        try { localStorage.setItem(key, '1'); } catch (e) {}
        show(false);
    });
    openBtn.addEventListener('click', () => show(true));
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Tugas-UX\resources\views/owner/dashboard.blade.php ENDPATH**/ ?>