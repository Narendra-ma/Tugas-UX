@extends('layouts.app')
@section('title', 'Garasi & Slot')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">Garasi &amp; slot saya</h1>
        <span class="text-body-secondary small">Kelola properti garasi dan ketersediaan slot</span>
    </div>
    <a class="btn btn-primary" href="{{ route('owner.garages.create') }}">
        <i class="bi bi-plus-lg me-1"></i> Tambah garasi
    </a>
</div>

@forelse ($garages as $garage)
    <div class="card mb-3">
        <div class="card-body p-3 p-md-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-building text-primary me-1"></i> {{ $garage->name }}
                    </h2>
                    @if ($garage->is_active)
                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill">
                            Aktif
                        </span>
                    @else
                        <span class="badge text-bg-secondary rounded-pill">Nonaktif</span>
                    @endif
                </div>
                <div class="text-body-secondary mb-1">
                    <i class="bi bi-geo-alt-fill text-primary me-1"></i> {{ $garage->city }} &middot;
                    <i class="bi bi-grid-3x3-gap ms-1 me-1"></i> <strong>{{ $garage->slots->where('is_active', true)->count() }}</strong> slot aktif
                </div>
                <div class="fw-bold fs-5 text-primary">
                    Rp {{ number_format($garage->price_monthly, 0, ',', '.') }} <span class="fs-6 fw-normal text-body-secondary">/ bulan</span>
                </div>
            </div>
            <div>
                <a class="btn btn-outline-primary" href="{{ route('owner.garages.edit', $garage) }}">
                    <i class="bi bi-pencil-square me-1"></i> Ubah &amp; Kelola Slot
                </a>
            </div>
        </div>
    </div>
@empty
    <div class="card p-4 text-center text-body-secondary">
        <i class="bi bi-building-add fs-1 mb-2"></i>
        <p class="mb-2">Belum ada garasi yang terdaftar.</p>
        <div>
            <a class="btn btn-primary" href="{{ route('owner.garages.create') }}">Tambah garasi pertama</a>
        </div>
    </div>
@endforelse
@endsection