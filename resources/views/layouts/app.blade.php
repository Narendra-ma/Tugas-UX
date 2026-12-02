<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Garasi Surya')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&family=Barlow+Condensed:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/garasi.css') }}" rel="stylesheet">
    <script>
        // set tema sebelum render supaya tidak berkedip
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="{{ auth()->check() && auth()->user()->isOwner() ? route('owner.dashboard') : route('garages.index') }}"><span class="brand-mark" aria-hidden="true"></span>Garasi Surya</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @unless (auth()->check() && auth()->user()->isOwner())
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('garages.index*') ? 'active' : '' }}" href="{{ route('garages.index') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('howto') ? 'active' : '' }}" href="{{ route('howto') }}">Cara Menyewa</a></li>
                @endunless
                @auth
                    @if (auth()->user()->isOwner())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.dashboard*') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}">Ringkasan</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.bookings.*') ? 'active' : '' }}" href="{{ route('owner.bookings.index') }}">Pengajuan</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.garages.*') ? 'active' : '' }}" href="{{ route('owner.garages.index') }}">Slot</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.documents.*') ? 'active' : '' }}" href="{{ route('owner.documents.index') }}">Surat</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('garages.apply') ? 'active' : '' }}" href="{{ route('garages.apply') }}">Ajukan Sewa</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('bookings.index*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Pengajuan Saya</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary" type="button" id="themeBtn" aria-label="Ganti mode terang atau gelap">Terang / Gelap</button>
                @auth
                    <span class="small text-body-secondary">{{ auth()->user()->name }}</span>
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

<footer class="site container text-center">Garasi Surya</footer>

@stack('modals')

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
