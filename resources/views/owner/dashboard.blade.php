@extends('layouts.app')
@section('title', 'Ringkasan')
@section('content')
@php
    $lateBySlot = $overdue->keyBy('slot_id');
    $guideSteps = [
        ['Atur garasi dan slot', 'Cek nama garasi, tarif sewa, dan slot mana yang aktif.', 'Buka Slot', route('owner.garages.index')],
        ['Jawab pengajuan sewa', 'Terima atau tolak pengajuan dalam 1x24 jam. Alasan penolakan sudah disiapkan dengan bahasa sopan.', 'Buka Pengajuan', route('owner.bookings.index')],
        ['Catat pembayaran', 'Setelah uang masuk, tekan "Tandai sudah dibayar" supaya slot tercatat terisi.', 'Buka Pengajuan', route('owner.bookings.index')],
        ['Simpan surat perjanjian', 'Foto atau unggah surat yang sudah ditandatangani supaya mudah dicari lagi.', 'Buka Surat', route('owner.documents.index')],
    ];
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">Ringkasan</h1>
        <div class="text-body-secondary">{{ today()->translatedFormat('l, j F Y') }}</div>
    </div>
    <button type="button" class="btn btn-outline-primary d-none" id="guide-open">Tampilkan panduan</button>
</div>

<section class="card border-primary border-2 mb-4 d-none" id="guide-card" aria-labelledby="guide-title">
    <div class="card-body p-4">
        <h2 class="h4" id="guide-title">Selamat datang, mulai dari sini</h2>
        <p class="mb-3">Ikuti empat langkah ini satu per satu. Anda bisa menutup panduan ini dan membukanya lagi kapan saja lewat tombol "Tampilkan panduan".</p>
        <ol class="list-unstyled mb-4">
            @foreach ($guideSteps as $i => [$title, $desc, $label, $url])
                <li class="d-flex gap-3 align-items-start mb-3">
                    <span class="badge rounded-pill text-bg-primary fs-5 flex-shrink-0">{{ $i + 1 }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $title }}</div>
                        <div class="text-body-secondary mb-2">{{ $desc }}</div>
                        <a class="btn btn-outline-primary" href="{{ $url }}">{{ $label }}</a>
                    </div>
                </li>
            @endforeach
        </ol>
        <button type="button" class="btn btn-primary" id="guide-close">Mengerti, tutup panduan</button>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a class="card h-100 text-decoration-none" href="{{ route('owner.bookings.index', ['status' => 'menunggu_konfirmasi']) }}">
            <div class="card-body">
                <div class="text-body-secondary">Pengajuan menunggu</div>
                <div class="display-6 fw-semibold">{{ $pendingCount }}</div>
                <div class="small text-body-secondary">perlu dijawab</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a class="card h-100 text-decoration-none" href="{{ route('owner.bookings.index', ['status' => 'dibayar']) }}">
            <div class="card-body">
                <div class="text-body-secondary">Sewa aktif</div>
                <div class="display-6 fw-semibold">{{ $activeCount }}</div>
                <div class="small text-body-secondary">sudah dibayar</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-body-secondary">Slot kosong hari ini</div>
                <div class="display-6 fw-semibold">{{ $freeSlots }}</div>
                <div class="small text-body-secondary">dari {{ $totalSlots }} slot aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-body-secondary">Pendapatan bulan ini</div>
                <div class="fs-3 fw-semibold">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
                <div class="small text-body-secondary">yang sudah dibayar</div>
            </div>
        </div>
    </div>
</div>

<h2 class="h5">Perlu perhatian</h2>
<div class="card mb-4">
    <div class="list-group list-group-flush">
        @forelse ($overdue->concat($dueSoon) as $booking)
            @php $late = $booking->isOverdue(); @endphp
            <div class="list-group-item p-3 {{ $late ? 'border-start border-danger border-4' : 'border-start border-warning border-4' }}">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <div class="fw-semibold">{{ $booking->user->name }} &middot; Slot {{ $booking->slot->code }} &middot; {{ $booking->plate }}</div>
                        <div>Jatuh tempo {{ $booking->end_date->translatedFormat('d F Y') }}</div>
                    </div>
                    <div>@include('partials.status-badge', ['booking' => $booking])</div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a class="btn btn-outline-primary" href="tel:{{ $booking->user->phone }}">Hubungi {{ $booking->user->phone }}</a>
                    @include('owner.bookings._actions')
                </div>
            </div>
        @empty
            <div class="list-group-item p-3 text-body-secondary">Tidak ada sewa yang terlambat atau jatuh tempo dalam 3 hari ke depan.</div>
        @endforelse
    </div>
</div>

<h2 class="h5">Slot hari ini</h2>
<div class="row g-2 mb-4">
    @foreach ($slots as $slot)
        @php
            $b = $slot->bookings->first();
            $late = $lateBySlot->get($slot->id);
            $state = $late ? ['Terlambat', 'danger'] : (! $b ? ['Kosong', 'success'] : ($b->status === 'dibayar' ? ['Terisi', 'secondary'] : ['Menunggu', 'warning']));
            $who = $late ?? $b;
        @endphp
        <div class="col-6 col-md-4 col-lg-2">
            <div class="border rounded p-2 text-center h-100">
                <div class="h5 mb-1">{{ $slot->code }}</div>
                <span class="badge text-bg-{{ $state[1] }}">{{ $state[0] }}</span>
                @if ($who)<div class="small mt-1">{{ $who->user->name }}<br>{{ $who->plate }}</div>@endif
            </div>
        </div>
    @endforeach
</div>

@if ($blacklist->isNotEmpty())
    <h2 class="h5">Catatan khusus</h2>
    <p class="text-body-secondary">Penyewa yang pernah diputus sewanya atau menunggak.</p>
    <div class="card mb-4">
        <ul class="list-group list-group-flush">
            @foreach ($blacklist as $row)
                <li class="list-group-item">
                    <div class="fw-semibold">{{ $row->name }} &middot; {{ $row->plate }}</div>
                    <div>{{ $row->reason }}@if ($row->arrears_amount > 0) &middot; menunggak Rp {{ number_format($row->arrears_amount, 0, ',', '.') }}@endif</div>
                </li>
            @endforeach
        </ul>
    </div>
@endif

<script>
(function () {
    const key = 'garasi_surya_panduan_pemilik_{{ auth()->id() }}';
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
@endsection
