<?php $__env->startSection('title', $garage->name); ?>
<?php $__env->startSection('content'); ?>
<?php
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
    $badge = ['tersedia' => 'success', 'menunggu' => 'warning', 'terisi' => 'danger'];
    $label = ['tersedia' => 'Tersedia', 'menunggu' => 'Menunggu', 'terisi' => 'Terisi'];
    $free = $garage->slots->filter(fn ($s) => $s->displayStatus() === 'tersedia');
?>

<section class="row g-4 align-items-center mb-5">
    <div class="col-lg-7">
        <h1 class="display-5 fw-bold"><?php echo e($garage->name); ?></h1>
        <p class="fs-5 mb-2">Garasi sewa bulanan di <?php echo e($garage->city); ?>, dikelola langsung oleh <?php echo e($garage->owner->name); ?>.</p>
        <p class="text-body-secondary"><?php echo e($garage->address); ?></p>
        <?php if($garage->description): ?><p><?php echo e($garage->description); ?></p><?php endif; ?>
        <p class="mb-4">
            <strong><?php echo e($free->count()); ?> dari <?php echo e($garage->slots->count()); ?> slot</strong>
            kosong pada <?php echo e(\Carbon\Carbon::parse($start)->translatedFormat('d M Y')); ?><?php if($end !== $start): ?> sampai <?php echo e(\Carbon\Carbon::parse($end)->translatedFormat('d M Y')); ?><?php endif; ?>.
        </p>
        <a class="btn btn-primary btn-lg" href="<?php echo e(route('garages.apply', ['start_date' => $start])); ?>">Ajukan sewa</a>
        <a class="btn btn-outline-secondary btn-lg" href="#slot">Lihat slot</a>
        <a class="btn btn-link btn-lg" href="<?php echo e(route('howto')); ?>">Cara menyewa</a>
    </div>
    <div class="col-lg-5">
        <?php if($garage->photo_path): ?>
            <img class="img-fluid rounded" src="<?php echo e(asset('storage/'.$garage->photo_path)); ?>" alt="Foto <?php echo e($garage->name); ?>">
        <?php else: ?>
            <div class="rounded border garage-img d-flex align-items-center justify-content-center text-body-secondary" style="height:260px">Foto garasi belum ditambahkan</div>
        <?php endif; ?>
    </div>
</section>

<section class="mb-5">
    <h2 class="h4 mb-3">Tarif sewa</h2>
    <div class="row g-3">
        <?php $__currentLoopData = ['price_daily' => 'Harian', 'price_weekly' => 'Mingguan', 'price_monthly' => 'Bulanan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body">
                    <div class="text-body-secondary"><?php echo e($name); ?></div>
                    <div class="h3 mb-0"><?php echo e($rp($garage->$col)); ?></div>
                </div></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($garage->size_note): ?><p class="small text-body-secondary mt-2 mb-0"><?php echo e($garage->size_note); ?></p><?php endif; ?>
</section>

<section class="mb-5" id="slot">
    <h2 class="h4 mb-3">Status slot</h2>
    <form method="GET" action="<?php echo e(route('garages.index')); ?>#slot" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <label class="form-label" for="start_date">Dari tanggal</label>
            <input class="form-control" type="date" id="start_date" name="start_date" value="<?php echo e($start); ?>">
        </div>
        <div class="col-sm-5 col-md-4">
            <label class="form-label" for="end_date">Sampai tanggal</label>
            <input class="form-control" type="date" id="end_date" name="end_date" value="<?php echo e($end); ?>">
        </div>
        <div class="col-sm-2 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100">Cek slot</button>
        </div>
    </form>

    <div class="row g-2">
        <?php $__currentLoopData = $garage->slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $status = $slot->displayStatus(); ?>
            <div class="col-4 col-md-2">
                <div class="border rounded p-3 text-center">
                    <div class="h5 mb-1"><?php echo e($slot->code); ?></div>
                    <span class="badge text-bg-<?php echo e($badge[$status]); ?>"><?php echo e($label[$status]); ?></span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Tugas-UX\resources\views/garages/landing.blade.php ENDPATH**/ ?>