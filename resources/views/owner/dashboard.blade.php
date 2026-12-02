@extends('layouts.app')
@section('title', 'Dashboard Pemilik')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Dashboard pemilik</h1>
    <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-restart-onboarding">
        Panduan langkah awal
    </button>
</div>

<h2 class="h5">Slot hari ini</h2>
<div class="row g-2 mb-4">
    @foreach ($slots as $slot)
        @php
            $b = $slot->bookings->first();
            $state = ! $b ? ['Kosong', 'success'] : ($b->status === 'dibayar' ? ['Terisi', 'danger'] : ['Menunggu', 'warning']);
        @endphp
        <div class="col-6 col-md-4 col-lg-2">
            <div class="border rounded p-2 text-center h-100">
                <div class="h5 mb-1">{{ $slot->code }}</div>
                <span class="badge text-bg-{{ $state[1] }}">{{ $state[0] }}</span>
                @if ($b)<div class="small mt-1">{{ $b->user->name }}<br>{{ $b->plate }}</div>@endif
            </div>
        </div>
    @endforeach
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn btn-primary" href="{{ route('owner.bookings.index') }}">Lihat pengajuan</a>
    <a class="btn btn-outline-primary" href="{{ route('owner.documents.index') }}">Simpan surat perjanjian</a>
    <a class="btn btn-outline-primary" href="{{ route('owner.garages.index') }}">Atur tarif dan slot</a>
</div>

<div class="card border-primary mb-4 d-none" id="owner-onboarding-card" aria-live="polite">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
                <span class="badge text-bg-primary mb-1" id="onboarding-step-badge">Langkah 1 dari 4</span>
                <h2 class="h5 mb-1" id="onboarding-step-title">Lengkapi profil &amp; tambah garasi pertama</h2>
                <p class="text-body-secondary mb-2" id="onboarding-step-desc">
                    Mulai dengan mendaftarkan data garasi, alamat, serta tarif sewa agar penyewa dapat menemukan lokasi Anda.
                </p>
            </div>
            <button type="button" class="btn-close" aria-label="Tutup panduan" id="btn-dismiss-onboarding"></button>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-2">
            <a href="{{ route('owner.garages.index') }}" class="btn btn-sm btn-primary" id="onboarding-step-action">
                Kelola Garasi
            </a>
            <button type="button" class="btn btn-sm btn-outline-primary" id="btn-next-onboarding">
                Langkah berikutnya
            </button>
            <button type="button" class="btn btn-sm btn-link text-body-secondary" id="btn-dismiss-onboarding-text">
                Jangan tampilkan lagi
            </button>
        </div>
    </div>
</div>

<div class="row g-3" id="owner-dashboard-metrics">
    <div class="col-md-4">
        <div class="card h-100" data-tooltip="Pantau pengajuan sewa yang menunggu persetujuan atau bukti bayar.">
            <div class="card-body">
                <div class="text-body-secondary small">Pengajuan masuk</div>
                <div class="fs-4 fw-semibold">{{ $pendingBookingsCount ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100" data-tooltip="Cek ketersediaan slot parkir aktif di setiap garasi milik Anda.">
            <div class="card-body">
                <div class="text-body-secondary small">Slot aktif</div>
                <div class="fs-4 fw-semibold">{{ $activeSlotsCount ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100" data-tooltip="Tinjau berkas surat/dokumen dan catatan khusus penyewa.">
            <div class="card-body">
                <div class="text-body-secondary small">Dokumen &amp; catatan</div>
                <div class="fs-4 fw-semibold">{{ $documentsCount ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const STORAGE_KEY = 'garasi_surya_owner_onboarding_done_v1';

    const steps = [
        {
            title: '1. Tambah dan atur garasi',
            desc: 'Buat data garasi, foto, dan tarif sewa agar penyewa bisa melihat informasi lengkap.',
            actionText: 'Buka Garasi',
            actionUrl: @json(\Illuminate\Support\Facades\Route::has('owner.garages.index') ? route('owner.garages.index') : '#')
        },
        {
            title: '2. Atur slot parkir',
            desc: 'Tambahkan slot pada garasi dan pastikan status slot aktif sebelum menerima booking.',
            actionText: 'Atur Slot',
            actionUrl: @json(\Illuminate\Support\Facades\Route::has('owner.garages.index') ? route('owner.garages.index') : '#')
        },
        {
            title: '3. Konfirmasi pengajuan & bukti bayar',
            desc: 'Tinjau pengajuan masuk dalam batas waktu 24 jam, lalu verifikasi bukti pembayaran penyewa.',
            actionText: 'Lihat Pengajuan',
            actionUrl: @json(\Illuminate\Support\Facades\Route::has('owner.bookings.index') ? route('owner.bookings.index') : '#')
        },
        {
            title: '4. Kelola dokumen & catatan khusus',
            desc: 'Simpan berkas pendukung dan pantau riwayat penyewa atau catatan khusus bila ada pelanggaran.',
            actionText: 'Buka Dokumen',
            actionUrl: @json(\Illuminate\Support\Facades\Route::has('owner.documents.index') ? route('owner.documents.index') : '#')
        }
    ];

    let currentStep = 0;
    const card = document.getElementById('owner-onboarding-card');
    const badge = document.getElementById('onboarding-step-badge');
    const titleEl = document.getElementById('onboarding-step-title');
    const descEl = document.getElementById('onboarding-step-desc');
    const actionEl = document.getElementById('onboarding-step-action');
    const nextBtn = document.getElementById('btn-next-onboarding');
    const dismissBtn = document.getElementById('btn-dismiss-onboarding');
    const dismissTextBtn = document.getElementById('btn-dismiss-onboarding-text');
    const restartBtn = document.getElementById('btn-restart-onboarding');

    function renderStep() {
        const step = steps[currentStep];
        badge.textContent = `Langkah ${currentStep + 1} dari ${steps.length}`;
        titleEl.textContent = step.title;
        descEl.textContent = step.desc;
        actionEl.textContent = step.actionText;
        actionEl.href = step.actionUrl;
        nextBtn.textContent = currentStep === steps.length - 1 ? 'Selesai' : 'Langkah berikutnya';
    }

    function openOnboarding(startIndex = 0) {
        currentStep = startIndex;
        renderStep();
        card.classList.remove('d-none');
    }

    function closeOnboarding(markCompleted = true) {
        card.classList.add('d-none');
        if (markCompleted) {
            localStorage.setItem(STORAGE_KEY, '1');
        }
    }

    if (!localStorage.getItem(STORAGE_KEY)) {
        openOnboarding(0);
    }

    nextBtn?.addEventListener('click', function () {
        if (currentStep < steps.length - 1) {
            currentStep += 1;
            renderStep();
        } else {
            closeOnboarding(true);
        }
    });

    dismissBtn?.addEventListener('click', function () {
        closeOnboarding(true);
    });

    dismissTextBtn?.addEventListener('click', function () {
        closeOnboarding(true);
    });

    restartBtn?.addEventListener('click', function () {
        localStorage.removeItem(STORAGE_KEY);
        openOnboarding(0);
    });

    // Tooltip ringan untuk elemen ber-atribut data-tooltip
    document.querySelectorAll('[data-tooltip]').forEach(function (el) {
        el.setAttribute('title', el.dataset.tooltip);
    });
});
</script>
@endsection