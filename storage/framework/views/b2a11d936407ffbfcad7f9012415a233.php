<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?php echo $__env->yieldContent('title', 'Garasi Surya'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&family=Barlow+Condensed:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo e(asset('css/garasi.css')); ?>" rel="stylesheet">
    <script>
        // set tema sebelum render supaya tidak berkedip
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(auth()->check() && auth()->user()->isOwner() ? route('owner.dashboard') : route('garages.index')); ?>"><span class="brand-mark" aria-hidden="true"></span>Garasi Surya</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <?php if (! (auth()->check() && auth()->user()->isOwner())): ?>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('garages.index*') ? 'active' : ''); ?>" href="<?php echo e(route('garages.index')); ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('howto') ? 'active' : ''); ?>" href="<?php echo e(route('howto')); ?>">Cara Menyewa</a></li>
                <?php endif; ?>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isOwner()): ?>
                        <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('owner.dashboard*') ? 'active' : ''); ?>" href="<?php echo e(route('owner.dashboard')); ?>">Ringkasan</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('owner.bookings.*') ? 'active' : ''); ?>" href="<?php echo e(route('owner.bookings.index')); ?>">Pengajuan</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('owner.garages.*') ? 'active' : ''); ?>" href="<?php echo e(route('owner.garages.index')); ?>">Slot</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('owner.documents.*') ? 'active' : ''); ?>" href="<?php echo e(route('owner.documents.index')); ?>">Surat</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('garages.apply') ? 'active' : ''); ?>" href="<?php echo e(route('garages.apply')); ?>">Ajukan Sewa</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('bookings.index*') ? 'active' : ''); ?>" href="<?php echo e(route('bookings.index')); ?>">Pengajuan Saya</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary" type="button" id="themeBtn" aria-label="Ganti mode terang atau gelap">Terang / Gelap</button>
                <?php if(auth()->guard()->check()): ?>
                    <span class="small text-body-secondary"><?php echo e(auth()->user()->name); ?></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-outline-danger">Keluar</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-outline-primary" href="<?php echo e(route('login')); ?>">Masuk</a>
                    <a class="btn btn-primary" href="<?php echo e(route('register')); ?>">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if(session('ok')): ?>
        <div class="alert alert-success"><?php echo e(session('ok')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="site container text-center">Garasi Surya</footer>

<?php echo $__env->yieldPushContent('modals'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('themeBtn').addEventListener('click', () => {
        const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('theme', next);
    });
</script>
<script>
    // input date mengikuti bahasa browser (bisa tampil bulan/tanggal), jadi tulis ulang dalam bahasa Indonesia
    document.querySelectorAll('input[type=date]').forEach(input => {
        const hint = document.createElement('div');
        hint.className = 'form-text';
        input.after(hint);
        const show = () => hint.textContent = input.value
            ? new Date(input.value + 'T00:00').toLocaleDateString('id-ID', {weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'})
            : '';
        input.addEventListener('input', show);
        show();
    });
</script>
</body>
</html>
<?php /**PATH C:\laragon\www\Tugas-UX\resources\views/layouts/app.blade.php ENDPATH**/ ?>