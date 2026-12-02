<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Garasi Surya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* teks dan tombol dibuat besar karena pemilik garasi berusia 60 tahun (lihat laporan UX) */
        html { font-size: 18px; }
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .btn, .form-control, .form-select { min-height: 44px; border-radius: 0.6rem; }
        .garage-img { height: 180px; object-fit: cover; background: var(--bs-secondary-bg); }

        /* Palet Warna Identitas Garasi Surya (Kontras Tinggi & Ramah Mata) */
        :root, [data-bs-theme="light"] {
            --bs-primary: #b45309;
            --bs-primary-rgb: 180, 83, 9;
            --bs-link-color: #b45309;
            --bs-link-hover-color: #92400e;
            --bs-body-bg: #f8fafc;
            --bs-body-color: #1e293b;
            --bs-tertiary-bg: #ffffff;
            --bs-border-color: #e2e8f0;
        }

        [data-bs-theme="dark"] {
            --bs-primary: #f59e0b;
            --bs-primary-rgb: 245, 158, 11;
            --bs-link-color: #fbbf24;
            --bs-link-hover-color: #f59e0b;
            --bs-body-bg: #0f172a;
            --bs-body-color: #f1f5f9;
            --bs-tertiary-bg: #1e293b;
            --bs-border-color: #334155;
        }

        /* Penyesuaian Tombol Primary agar kontras dan jelas */
        .btn-primary {
            --bs-btn-bg: #b45309;
            --bs-btn-border-color: #b45309;
            --bs-btn-hover-bg: #92400e;
            --bs-btn-hover-border-color: #92400e;
            --bs-btn-active-bg: #78350f;
            --bs-btn-active-border-color: #78350f;
            --bs-btn-color: #ffffff;
            font-weight: 600;
        }
        [data-bs-theme="dark"] .btn-primary {
            --bs-btn-bg: #f59e0b;
            --bs-btn-border-color: #f59e0b;
            --bs-btn-hover-bg: #d97706;
            --bs-btn-hover-border-color: #d97706;
            --bs-btn-color: #0f172a;
        }

        .btn-outline-primary {
            --bs-btn-color: #b45309;
            --bs-btn-border-color: #b45309;
            --bs-btn-hover-bg: #b45309;
            --bs-btn-hover-border-color: #b45309;
            --bs-btn-hover-color: #ffffff;
            font-weight: 600;
        }
        [data-bs-theme="dark"] .btn-outline-primary {
            --bs-btn-color: #fbbf24;
            --bs-btn-border-color: #fbbf24;
            --bs-btn-hover-bg: #f59e0b;
            --bs-btn-hover-border-color: #f59e0b;
            --bs-btn-hover-color: #0f172a;
        }

        /* Kedalaman Visual pada Navbar dan Card */
        .navbar {
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .navbar-brand {
            color: var(--bs-primary) !important;
            letter-spacing: -0.02em;
        }
        .card, .border.rounded, .border.rounded-3 {
            background-color: var(--bs-tertiary-bg);
            border-color: var(--bs-border-color) !important;
            border-radius: 0.85rem !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
    </style>
    <script>
        // set tema sebelum render supaya tidak berkedip
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('garages.index') }}">
            <i class="bi bi-sun-fill"></i> Garasi Surya
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('garages.index') }}">Cari Garasi</a></li>
                @auth
                    @if (auth()->user()->isOwner())
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.dashboard') }}">Ringkasan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.bookings.index') }}">Pengajuan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.garages.index') }}">Garasi &amp; Slot</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.documents.index') }}">Surat</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('bookings.index') }}">Pengajuan Saya</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary" type="button" id="themeBtn" aria-label="Ganti mode terang atau gelap">
                    <i class="bi bi-circle-half me-1"></i> Terang / Gelap
                </button>
                @auth
                    <span class="small text-body-secondary fw-medium">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-danger">Keluar</button>
                    </form>
                @else
                    <a class="btn btn-outline-primary" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('themeBtn').addEventListener('click', () => {
        const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('theme', next);
    });
</script>
</body>
</html>