@extends('layouts.app')
@section('title', 'Dashboard Pemilik')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Ringkasan</h1>
    <span class="text-body-secondary small">Pantauan garasi &amp; penyewa hari ini</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-body-secondary small fw-medium">Sewa aktif</span>
                    <i class="bi bi-car-front-fill text-primary fs-4"></i>
                </div>
                <div class="h3 fw-bold mb-0">{{ $activeCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-body-secondary small fw-medium">Slot kosong hari ini</span>
                    <i class="bi bi-grid-check text-success fs-4"></i>
                </div>
                <div class="h3 fw-bold mb-0">{{ $freeSlots }} <span class="fs-5 fw-normal text-body-secondary">/ {{ $totalSlots }}</span></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-body-secondary small fw-medium">Pendapatan bulan ini</span>
                    <i class="bi bi-wallet2 text-primary fs-4"></i>
                </div>
                <div class="h4 fw-bold text-primary mb-0">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 {{ $pendingCount > 0 ? 'border-primary' : '' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-body-secondary small fw-medium">Menunggu jawaban Anda</span>
                    <i class="bi bi-bell-fill {{ $pendingCount > 0 ? 'text-primary' : 'text-body-secondary' }} fs-4"></i>
                </div>
                <div class="h3 fw-bold mb-0">
                    <a class="text-decoration-none stretched-link" href="{{ route('owner.bookings.index', ['status' => 'menunggu_konfirmasi']) }}">
                        {{ $pendingCount }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-3 mb-4">
            <h2 class="h5 fw-bold text-danger mb-3">
                <i class="bi bi-exclamation-octagon-fill me-1"></i> Terlambat ({{ $overdue->count() }})
            </h2>
            @forelse ($overdue as $b)
                <div class="border border-danger-subtle bg-danger-subtle bg-opacity-10 rounded p-3 mb-2">
                    <div class="fw-bold">{{ $b->user->name }} &middot; <span class="text-danger">Slot {{ $b->slot->code }}</span> &middot; {{ $b->plate }}</div>
                    <div class="small text-body-secondary mt-1">
                        <i class="bi bi-calendar-x me-1"></i> Jatuh tempo {{ $b->end_date->translatedFormat('d M Y') }} &middot;
                        <i class="bi bi-telephone ms-1 me-1"></i> HP {{ $b->user->phone }}
                    </div>
                </div>
            @empty
                <p class="text-body-secondary mb-0">Tidak ada penyewa yang terlambat.</p>
            @endforelse
        </div>

        <div class="card p-3">
            <h2 class="h5 fw-bold mb-3">
                <i class="bi bi-clock-history text-primary me-1"></i> Segera jatuh tempo (3 hari)
            </h2>
            @forelse ($dueSoon as $b)
                <div class="border rounded p-3 mb-2">
                    <div class="fw-bold">{{ $b->user->name }} &middot; <span class="text-primary">Slot {{ $b->slot->code }}</span> &middot; {{ $b->plate }}</div>
                    <div class="small text-body-secondary mt-1">
                        <i class="bi bi-calendar-event me-1"></i> Jatuh tempo {{ $b->end_date->translatedFormat('d M Y') }} &middot;
                        <i class="bi bi-telephone ms-1 me-1"></i> HP {{ $b->user->phone }}
                    </div>
                </div>
            @empty
                <p class="text-body-secondary mb-0">Tidak ada yang jatuh tempo dalam 3 hari ke depan.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-3">
            <h2 class="h5 fw-bold mb-3">
                <i class="bi bi-shield-exclamation text-danger me-1"></i> Catatan khusus (penyewa bermasalah)
            </h2>
            @forelse ($blacklist as $row)
                <div class="border border-danger rounded p-3 mb-2">
                    <div class="fw-bold">{{ $row->name }} &middot; <span class="badge text-bg-danger">{{ $row->plate }}</span></div>
                    <div class="small text-body-secondary mt-1">
                        {{ $row->reason }} &middot; tunggakan <strong class="text-danger">Rp {{ number_format($row->arrears_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>
            @empty
                <p class="text-body-secondary mb-0">Belum ada catatan khusus.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection