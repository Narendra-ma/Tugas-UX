<?php $__env->startSection('title', 'Masuk'); ?>
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <h1 class="h3 mb-1">Masuk</h1>
                <p class="text-body-secondary">Pilih masuk sebagai siapa.</p>

                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="btn-group w-100 mb-3" role="group" aria-label="Masuk sebagai">
                        <input type="radio" class="btn-check" id="role-tenant" name="role" value="tenant" autocomplete="off" <?php echo e(old('role', 'tenant') === 'tenant' ? 'checked' : ''); ?>>
                        <label class="btn btn-outline-primary" for="role-tenant">Penyewa</label>
                        <input type="radio" class="btn-check" id="role-owner" name="role" value="owner" autocomplete="off" <?php echo e(old('role') === 'owner' ? 'checked' : ''); ?>>
                        <label class="btn btn-outline-primary" for="role-owner">Pemilik / Admin</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Kata sandi</label>
                        <div class="pw">
                            <input class="form-control" type="password" id="password" name="password" required autocomplete="current-password">
                            <button type="button" id="showPw">Lihat</button>
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                        <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                    </div>
                    <button class="btn btn-primary w-100">Masuk</button>
                </form>

                <p class="mt-3 mb-0" id="registerLink">Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar sebagai penyewa</a></p>
                <p class="mt-3 mb-0 d-none" id="ownerNote">Akun pemilik dibuat oleh pengelola sistem, tidak lewat pendaftaran.</p>
            </div>
        </div>
        <p class="small text-body-secondary mt-3">Akun contoh: dimas@example.test (penyewa) atau surya@garasi.test (pemilik), kata sandi <code>password</code>.</p>
    </div>
</div>

<script>
    const owner = document.getElementById('role-owner');
    const sync = () => {
        document.getElementById('registerLink').classList.toggle('d-none', owner.checked);
        document.getElementById('ownerNote').classList.toggle('d-none', !owner.checked);
    };
    document.querySelectorAll('input[name=role]').forEach(r => r.addEventListener('change', sync));
    sync();

    document.getElementById('showPw').addEventListener('click', e => {
        const pw = document.getElementById('password');
        pw.type = pw.type === 'password' ? 'text' : 'password';
        e.target.textContent = pw.type === 'password' ? 'Lihat' : 'Sembunyi';
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Tugas-UX\resources\views/auth/login.blade.php ENDPATH**/ ?>