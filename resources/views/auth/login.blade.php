@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center py-2">
    <div class="col-md-7 col-lg-5">
        <div class="card p-3 p-md-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                     style="width: 56px; height: 56px; background: rgba(180, 83, 9, 0.12);">
                    <i class="bi bi-sun-fill text-primary fs-3"></i>
                </div>
                <h1 class="h3 fw-bold mb-1">Masuk</h1>
                <p class="text-body-secondary small mb-0">Silakan masuk ke akun Garasi Surya Anda</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-medium" for="email">
                        <i class="bi bi-envelope text-primary me-1"></i> Email
                    </label>
                    <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium" for="password">
                        <i class="bi bi-lock text-primary me-1"></i> Kata sandi
                    </label>
                    <div class="input-group">
                        <input class="form-control" type="password" id="password" name="password" required>
                        <button class="btn btn-outline-secondary" type="button" id="toggleLoginPass" aria-label="Tampilkan kata sandi">
                            <i class="bi bi-eye" id="toggleLoginIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                    <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                </div>

                <button class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <hr class="my-4">
            <p class="text-center text-body-secondary mb-0">
                Belum punya akun? <a class="fw-bold text-decoration-none" href="{{ route('register') }}">Daftar sebagai penyewa</a>
            </p>
        </div>
    </div>
</div>

<script>
    document.getElementById('toggleLoginPass')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleLoginIcon');
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>
@endsection