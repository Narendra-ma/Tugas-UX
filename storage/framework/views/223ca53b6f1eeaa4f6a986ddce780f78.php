<?php $__env->startSection('title', 'Ajukan Sewa'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
    $free = $garage->slots->filter(fn ($s) => $s->displayStatus() === 'tersedia');
    $unit = ['daily' => 'hari', 'weekly' => 'minggu', 'monthly' => 'bulan'];
    $fmt = fn ($d) => \Carbon\Carbon::parse($d)->translatedFormat('d F Y');
?>
<a href="<?php echo e(route('garages.index')); ?>">&larr; Kembali ke beranda</a>
<h1 class="h3 mt-2 mb-1">Ajukan sewa</h1>
<p class="text-body-secondary"><?php echo e($garage->name); ?>, <?php echo e($garage->city); ?>. Pemilik menjawab paling lama 1&times;24 jam.</p>

<h2 class="h5 mt-4">1. Kapan dan berapa lama?</h2>
<form method="GET" action="<?php echo e(route('garages.apply')); ?>" class="row g-2 mb-2">
    <div class="col-md-4">
        <label class="form-label" for="start_date">Mulai sewa</label>
        <input class="form-control" type="date" id="start_date" name="start_date" value="<?php echo e($start); ?>" min="<?php echo e(today()->toDateString()); ?>">
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label" for="qty">Lama sewa</label>
        <input class="form-control" type="number" id="qty" name="qty" min="1" max="24" value="<?php echo e($qty); ?>">
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="period">Satuan</label>
        <select class="form-select" id="period" name="period">
            <?php $__currentLoopData = $unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php if($period === $key): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-outline-primary w-100">Cek slot kosong</button>
    </div>
</form>
<p class="mb-4"><strong><?php echo e($fmt($start)); ?> sampai <?php echo e($fmt($end)); ?></strong> (<?php echo e($days); ?> hari)</p>

<h2 class="h5">2. Pilih slot dan isi data mobil</h2>
<?php if(auth()->user()->isOwner()): ?>
    <div class="alert alert-secondary">Akun pemilik tidak bisa mengajukan sewa. Buka <a href="<?php echo e(route('owner.dashboard')); ?>">Ringkasan</a> untuk mengelola garasi.</div>
<?php elseif($free->isEmpty()): ?>
    <div class="alert alert-warning">Semua slot terisi pada tanggal ini. Ganti tanggal mulai atau lama sewa di atas.</div>
<?php else: ?>
    <form method="POST" action="<?php echo e(route('bookings.store', $garage)); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="start_date" value="<?php echo e($start); ?>">
        <input type="hidden" name="end_date" value="<?php echo e($end); ?>">
        <input type="hidden" name="period" value="<?php echo e($period); ?>">

        <div class="row g-2 mb-3">
            <?php $__currentLoopData = $free; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <input type="radio" class="btn-check" name="slot_id" id="slot<?php echo e($slot->id); ?>" value="<?php echo e($slot->id); ?>" required <?php if(old('slot_id') == $slot->id): echo 'checked'; endif; ?>>
                    <label class="btn btn-outline-primary w-100 text-start py-2" for="slot<?php echo e($slot->id); ?>">
                        <span class="fs-5 fw-bold d-block">Slot <?php echo e($slot->code); ?></span>
                        <span class="small d-block"><?php echo e($slot->note ?: 'Slot mobil'); ?></span>
                        <span class="small d-block"><?php echo e($rp($garage->priceFor($period))); ?> / <?php echo e($unit[$period]); ?></span>
                    </label>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php $__errorArgs = ['slot_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger mb-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="car_type">Tipe mobil</label>
                <input class="form-control" id="car_type" name="car_type" value="<?php echo e(old('car_type')); ?>" placeholder="Avanza, Brio..." required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="plate">Plat nomor</label>
                <input class="form-control" id="plate" name="plate" value="<?php echo e(old('plate')); ?>" placeholder="DK 1234 AB" required>
            </div>
        </div>

        <div class="card card-body mb-3">
            <div class="text-body-secondary">Perkiraan total</div>
            <div class="h3 mb-0"><?php echo e($rp($total)); ?></div>
            <?php if($discount): ?><div class="small text-success">Sudah termasuk diskon <?php echo e($discount); ?>%.</div><?php endif; ?>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="agree" name="agree" value="1" required>
            <label class="form-check-label" for="agree">
                Saya setuju dengan Syarat &amp; Ketentuan dan mengizinkan pemilik menyimpan data identitas serta plat kendaraan saya.
            </label>
        </div>
        <button class="btn btn-primary btn-lg">Kirim pengajuan</button>
    </form>
<?php endif; ?>

<p class="mt-4 small text-body-secondary">Belum tahu alurnya? <a href="<?php echo e(route('howto')); ?>">Baca cara menyewa</a>.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Tugas-UX\resources\views/garages/apply.blade.php ENDPATH**/ ?>