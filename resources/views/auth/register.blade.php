@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center py-2">
    <div class="col-md-7 col-lg-5">
        <div class="card p-3 p-md-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                     style="width: 56px; height: 56px; background: rgba(180, 83, 9, 0.12);">
                    <i class="bi bi-person-plus-fill text-primary fs-3"></i>
                </div>
                <h1 class="h3 fw-bold mb-1">Daftar sebagai penyewa</h1>
                <p class="text-body-secondary small mb-0">Buat akun untuk mulai mengajukan sewa garasi</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-medium" for="name">
                        <i class="bi bi-person text-primary me-1"></i> Nama lengkap
                    </label>
                    <input class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium" for="email">
                        <i class="bi bi-envelope text-primary me-1"></i> Email
                    </label>
                    <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium" for="phone">
                        <i class="bi bi-telephone text-primary me-1"></i> Nomor HP
                    </label>
                    <input class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="081234567890" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium" for="password">
                        <i class="bi bi-lock text-primary me-1"></i> Kata sandi (min. 8 karakter)
                    </label>
                    <div class="input-group">
                        <input class="form-control" type="password" id="password" name="password" required>
                        <button class="btn btn-outline-secondary" type="button" data-toggle-pass="password" aria-label="Tampilkan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium" for="password_confirmation">
                        <i class="bi bi-shield-check text-primary me-1"></i> Ulangi kata sandi
                    </label>
                    <div class="input-group">
                        <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required>
                        <button class="btn btn-outline-secondary" type="button" data-toggle-pass="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Daftar
                </button>
            </form>

            <hr class="my-4">
            <p class="text-center text-body-secondary mb-0">
                Sudah punya akun? <a class="fw-bold text-decoration-none" href="{{ route('login') }}">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('[data-toggle-pass]').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.togglePass);
            const icon = this.querySelector('i');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
</script>
@endsection